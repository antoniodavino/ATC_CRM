<?php
header('Content-Type: application/json; charset=utf-8');
class Portal_GetServiceConfig_API extends Portal_Default_API {

    public function requireLogin() {
        return false;
    }

    public function process(Portal_Request $request) {
        header('Cache-Control: private, max-age=600');
        $response = new Portal_Response();
        try {
            $config = self::getPortalConfig();
        } catch (Exception $e) {
            $response->setResult([]);
            return $response;
        }
        $services = isset($config['portal']['services']) ? $config['portal']['services'] : [];

        $id = trim((string) $request->get('id'));

        if ($id && $id !== 'all') {
            foreach ($services as $svc) {
                if (isset($svc['id']) && $svc['id'] === $id) {
                    $response->setResult($svc);
                    return $response;
                }
            }
            $response->setResult(null);
            return $response;
        }

        // Return catalog: only id/title/description/category/icon/pagopa for active services
        $catalog = [];
        foreach ($services as $svc) {
            if (!empty($svc['active'])) {
                $entry = [
                    'id'          => $svc['id'],
                    'title'       => isset($svc['label']) ? $svc['label'] : (isset($svc['title']) ? $svc['title'] : ''),
                    'description' => isset($svc['description']) ? $svc['description'] : '',
                    'category'    => isset($svc['category']) ? $svc['category'] : '',
                    'icon'        => isset($svc['icon']) ? $svc['icon'] : '',
                ];
                if (!empty($svc['pagopa'])) {
                    $entry['pagopa'] = $svc['pagopa'];
                }
                $catalog[] = $entry;
            }
        }

        $response->setResult($catalog);
        return $response;
    }
}
