<?php
class Portal_IndexDocument_API extends Portal_Default_API {
    public function requireLogin() { return true; }

    public function process(Portal_Request $request) {
        $response     = new Portal_Response();
        $documentId   = trim((string) $request->get('document_id'));
        $documentName = trim((string) $request->get('document_name'));

        $wsContactId = Portal_Session::get('contact_id');
        $parts       = explode('x', (string) $wsContactId);
        $contactId   = (count($parts) === 2 && (int)$parts[1] > 0) ? (int)$parts[1] : (int)$wsContactId;

        if (!$documentId) {
            $response->setError(400, 'document_id required');
            return $response;
        }

        $conn = self::openDb();

        $st = $conn->prepare("SELECT filename, filetype FROM vtiger_attachments WHERE attachmentsid = ?");
        if (!$st) {
            $conn->close();
            $response->setError(500, 'DB error');
            return $response;
        }
        $st->bind_param('s', $documentId);
        $st->execute();
        $row = $st->get_result()->fetch_assoc();
        $st->close();

        if (!$row) {
            $conn->close();
            $response->setError(404, 'Document not found');
            return $response;
        }

        $filename = $row['filename'];
        $filetype = $row['filetype'];
        $ext      = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        $uploadDir = realpath(dirname(__FILE__) . '/../../../../storage/') . '/';
        $filePath  = $uploadDir . $documentId . '_' . $filename;

        if (!file_exists($filePath)) {
            $conn->close();
            $response->setError(404, 'File not found: ' . $filePath);
            return $response;
        }

        $text = '';

        if ($ext === 'txt' || stripos($filetype, 'text/plain') !== false) {
            $text = file_get_contents($filePath);

        } elseif ($ext === 'docx') {
            $zip = new ZipArchive();
            if ($zip->open($filePath) === true) {
                $xml = $zip->getFromName('word/document.xml');
                $zip->close();
                $xml  = str_replace(['</w:p>', '</w:r>', '<w:br/>'], "\n", $xml);
                $text = strip_tags($xml);
            }

        } elseif ($ext === 'pdf' || stripos($filetype, 'pdf') !== false) {
            $raw    = file_get_contents($filePath);
            $text   = '';
            $offset = 0;
            while (($start = strpos($raw, 'BT', $offset)) !== false) {
                $end = strpos($raw, 'ET', $start);
                if ($end === false) break;
                $block = substr($raw, $start, $end - $start);
                preg_match_all('/\(([^)]*)\)/', $block, $m);
                foreach ($m[1] as $str) {
                    $str   = preg_replace('/\\\\\d{3}/', ' ', $str);
                    $str   = str_replace(['\\n','\\r','\\t'], ' ', $str);
                    $text .= $str . ' ';
                }
                $offset = $end + 2;
            }
            if (!trim($text)) {
                preg_match_all('/\(([^\)]{3,})\)/', $raw, $m);
                $text = implode(' ', $m[1]);
            }

        } else {
            $raw  = file_get_contents($filePath);
            $text = preg_replace('/[^\x20-\x7E\xC0-\xFF\n]/u', ' ', $raw);
        }

        $text = trim(preg_replace('/\s+/', ' ', mb_convert_encoding($text, 'UTF-8', 'UTF-8')));

        if (strlen($text) < 20) {
            $conn->close();
            $response->setResult(['chunks' => 0, 'message' => 'Testo non estraibile da questo documento']);
            return $response;
        }

        $words     = preg_split('/\s+/', $text);
        $total     = count($words);
        $chunkSize = 500;
        $overlap   = 50;
        $chunks    = [];
        for ($i = 0; $i < $total; $i += ($chunkSize - $overlap)) {
            $slice    = array_slice($words, $i, $chunkSize);
            $chunks[] = implode(' ', $slice);
            if ($i + $chunkSize >= $total) break;
        }

        $stDel = $conn->prepare("DELETE FROM atc_rag_chunks WHERE contact_id = ? AND document_id = ?");
        $stDel->bind_param('is', $contactId, $documentId);
        $stDel->execute();
        $stDel->close();

        $stIns = $conn->prepare("INSERT INTO atc_rag_chunks (contact_id, document_id, document_name, chunk_index, chunk_text) VALUES (?,?,?,?,?)");
        foreach ($chunks as $idx => $chunk) {
            $stIns->bind_param('issis', $contactId, $documentId, $documentName, $idx, $chunk);
            $stIns->execute();
        }
        $stIns->close();

        $conn->close();

        $response->setResult(['chunks' => count($chunks), 'document' => $documentName]);
        return $response;
    }
}
