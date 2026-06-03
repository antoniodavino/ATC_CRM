{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.2
* ("License.txt"); You may not use this file except in compliance with the License
* The Original Code is: Vtiger CRM Open Source
* The Initial Developer of the Original Code is Vtiger.
* Portions created by Vtiger are Copyright (C) Vtiger.
* All Rights Reserved.
* HelpDesk override: standalone ticket creation form (replaces modal).
************************************************************************************}

{literal}
<script type="text/javascript">
function HelpDesk_EditPage_Component($scope, $api, $webapp, $http) {
    $scope.data        = {};
    $scope.editRecord  = {};
    $scope.submit      = false;
    $scope.categoryOptions  = [];
    $scope.priorityOptions  = [];

    // --- Cascade czrm_ ---
    $scope.servizioOptions     = [];
    $scope.allCategoriaOptions = [];
    $scope.allS1Options        = [];
    $scope.categoriaOptions    = [];
    $scope.s1Options           = [];

    var language = ($scope.$parent && $scope.$parent.language) ? $scope.$parent.language : 'it_it';

    $api.get('HelpDesk/DescribeModule', {language: language}).success(function (structure) {
        angular.forEach(structure.describe.fields, function (field) {
            if (field.name === 'ticketcategories' && field.type.picklistValues) {
                $scope.categoryOptions = field.type.picklistValues;
                if ($scope.categoryOptions.length > 0) {
                    $scope.data.ticketcategories = $scope.categoryOptions[0].value;
                }
            }
            if (field.name === 'ticketpriorities' && field.type.picklistValues) {
                $scope.priorityOptions = field.type.picklistValues;
                var defaultSet = false;
                angular.forEach($scope.priorityOptions, function (p) {
                    if (!defaultSet && p.value === 'Normal') {
                        $scope.data.ticketpriorities = p.value;
                        defaultSet = true;
                    }
                });
                if (!defaultSet && $scope.priorityOptions.length > 0) {
                    $scope.data.ticketpriorities = $scope.priorityOptions[0].value;
                }
            }
            // --- Picklist czrm_ — estratte dal DescribeModule (stessa fonte del CRM) ---
            if (field.name === 'czrm_servizio' && field.type && field.type.picklistValues) {
                $scope.servizioOptions = field.type.picklistValues;
            }
            if (field.name === 'czrm_categoria' && field.type && field.type.picklistValues) {
                $scope.allCategoriaOptions = field.type.picklistValues;
            }
            if (field.name === 'czrm_sottocategoria1' && field.type && field.type.picklistValues) {
                $scope.allS1Options = field.type.picklistValues;
            }
        });
    });

    // Cascade: Servizio → abilita Categoria, resetta Sottocategoria
    $scope.$watch('data.czrm_servizio', function (val) {
        $scope.data.czrm_categoria       = '';
        $scope.data.czrm_sottocategoria1 = '';
        $scope.s1Options                 = [];
        $scope.categoriaOptions          = val ? $scope.allCategoriaOptions : [];
    });

    // Cascade: Categoria → abilita Sottocategoria
    $scope.$watch('data.czrm_categoria', function (val) {
        $scope.data.czrm_sottocategoria1 = '';
        $scope.s1Options                 = val ? $scope.allS1Options : [];
    });

    $scope.save = function (valid) {
        if (!valid) {
            $scope.submit = true;
            return;
        }
        $webapp.busy(true);
        $api.post('HelpDesk/SaveRecord', {record: $scope.data}).success(function (savedRecord) {
            $webapp.busy(false);
            if (savedRecord.record !== undefined) {
                var ticketId = savedRecord.record.id;
                if ($scope.editRecord.attachedFile && $scope.editRecord.attachedFile.length > 0) {
                    var fd = new FormData();
                    fd.append('module', 'Documents');
                    fd.append('api', 'UploadAttachment');
                    fd.append('parentId', ticketId);
                    fd.append('file', $scope.editRecord.attachedFile[0]);
                    $http.post('index.php?', fd, {
                        transformRequest: angular.identity,
                        headers: {'Content-Type': undefined}
                    }).then(function () {
                        window.location.href = 'index.php?module=HelpDesk&view=Detail&id=' + ticketId;
                    }, function () {
                        window.location.href = 'index.php?module=HelpDesk&view=Detail&id=' + ticketId;
                    });
                } else {
                    window.location.href = 'index.php?module=HelpDesk&view=Detail&id=' + ticketId;
                }
            } else {
                alert(savedRecord.message || 'Errore nel salvataggio.');
            }
        });
    };

    $scope.cancel = function () {
        window.location.href = 'index.php?module=HelpDesk';
    };
}
</script>

<div class="container-fluid" ng-controller="HelpDesk_EditPage_Component">
    <div class="row" style="margin-top:20px;">
        <div class="col-lg-8 col-lg-offset-2 col-md-10 col-md-offset-1 col-sm-12 col-xs-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <i class="ti ti-circle-plus atc-icon-mr6"></i>
                        {{'Nuova Pratica' | translate}}
                    </h3>
                </div>
                <div class="panel-body">
                    <form name="ticketForm" novalidate>

                        <div class="mb-3"
                             ng-class="{'has-error': ticketForm.ticket_title.$error.required && submit}">
                            <label>{{'Titolo' | translate}} <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="ticket_title"
                                   ng-model="data.ticket_title" required>
                            <span class="help-block text-danger"
                                  ng-show="ticketForm.ticket_title.$error.required && submit">
                                {{'Campo obbligatorio.' | translate}}
                            </span>
                        </div>

                        <!-- Cascade Servizio → Categoria → Sottocategoria -->
                        <div class="mb-3"
                             ng-class="{'has-error': ticketForm.czrm_servizio.$error.required && submit}">
                            <label>{{'Servizio' | translate}} <span class="text-danger">*</span></label>
                            <select class="form-control" name="czrm_servizio"
                                    ng-model="data.czrm_servizio"
                                    ng-options="o.value as o.label for o in servizioOptions"
                                    required>
                                <option value="">{{'-- Seleziona Servizio --' | translate}}</option>
                            </select>
                            <span class="help-block text-danger"
                                  ng-show="ticketForm.czrm_servizio.$error.required && submit">
                                {{'Campo obbligatorio.' | translate}}
                            </span>
                        </div>

                        <div class="mb-3">
                            <label>{{'Categoria' | translate}}</label>
                            <select class="form-control" name="czrm_categoria"
                                    ng-model="data.czrm_categoria"
                                    ng-options="o.value as o.label for o in categoriaOptions"
                                    ng-disabled="!data.czrm_servizio">
                                <option value="">{{'-- Seleziona Categoria --' | translate}}</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>{{'Sottocategoria' | translate}}</label>
                            <select class="form-control" name="czrm_sottocategoria1"
                                    ng-model="data.czrm_sottocategoria1"
                                    ng-options="o.value as o.label for o in s1Options"
                                    ng-disabled="!data.czrm_categoria">
                                <option value="">{{'-- Seleziona Sottocategoria --' | translate}}</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label>{{'Categoria' | translate}}</label>
                                    <select class="form-control" name="ticketcategories"
                                            ng-model="data.ticketcategories"
                                            ng-options="opt.value as opt.label for opt in categoryOptions">
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-3">
                                    <label>{{'Priorità' | translate}}</label>
                                    <select class="form-control" name="ticketpriorities"
                                            ng-model="data.ticketpriorities"
                                            ng-options="opt.value as opt.label for opt in priorityOptions">
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label>{{'Descrizione' | translate}}</label>
                            <textarea class="form-control" name="description"
                                      ng-model="data.description"
                                      rows="5" style="resize:vertical;"></textarea>
                        </div>

                        <div class="mb-3">
                            <label>
                                {{'Allega documento' | translate}}
                                <small style="color:#6C7A8D;font-weight:normal;">{{'(opzionale)' | translate}}</small>
                            </label>
                            <div>
                                <label class="btn btn-default" style="cursor:pointer;margin-bottom:0;">
                                    <i class="ti ti-paperclip"></i>
                                    {{'Scegli file' | translate}}
                                    <input type="file" file-input="editRecord.attachedFile" style="display:none;">
                                </label>
                                <span ng-if="editRecord.attachedFile"
                                      style="margin-left:10px;font-size:12px;color:#003D82;vertical-align:middle;">
                                    <i class="ti ti-circle-check atc-icon-success"></i>{{editRecord.attachedFile[0].name}}
                                </span>
                                <span ng-show="message"
                                      style="margin-left:10px;font-size:12px;color:#c0392b;vertical-align:middle;">
                                    {{'File troppo grande (max 25MB)' | translate}}
                                </span>
                            </div>
                        </div>

                        <div style="margin-top:24px;border-top:1px solid #eee;padding-top:16px;">
                            <button type="button" class="btn btn-default" ng-click="cancel()">
                                {{'Annulla' | translate}}
                            </button>
                            <button type="submit" class="btn btn-primary"
                                    ng-click="save(ticketForm.$valid)"
                                    style="margin-left:10px;">
                                <i class="ti ti-device-floppy atc-icon-mr5"></i>
                                {{'Salva' | translate}}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
{/literal}
