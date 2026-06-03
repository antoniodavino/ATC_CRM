{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.2
* ("License.txt"); You may not use this file except in compliance with the License
* The Original Code is: Vtiger CRM Open Source
* The Initial Developer of the Original Code is Vtiger.
* Portions created by Vtiger are Copyright (C) Vtiger.
* All Rights Reserved.
* HelpDesk override: Numero Ticket e Data di Apertura fissi in cima alla sezione sinistra.
************************************************************************************}

{literal}
    <div ng-class="{'col-lg-5 col-md-5 col-sm-12 col-xs-12 leftEditContent':splitContentView, 'col-lg-12 col-md-12 col-sm-12 col-xs-12 leftEditContent nosplit':!splitContentView}">
        <div class="container-fluid">
            <div class="row">

                <div class="row detailRow" ng-if="record['Numero Ticket']">
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <label class="fieldLabel">Numero Ticket</label>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                        <span class="value detail-break">{{record['Numero Ticket']}}</span>
                    </div>
                </div>

                <div class="row detailRow" ng-if="record['Data di Apertura']">
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <label class="fieldLabel">Data di Apertura</label>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                        <span class="value detail-break">{{record['Data di Apertura']}}</span>
                    </div>
                </div>

                <div class="row detailRow"
                     ng-hide="fieldname=='id' || fieldname=='' || fieldname=='identifierName' || fieldname=='{{header}}' || fieldname=='documentExists' || fieldname=='referenceFields' || fieldname=='Numero Ticket' || fieldname=='Data di Apertura' || fieldname=='Assegnatario' || fieldname=='Tipologia' || fieldname=='Soluzione'"
                     ng-repeat="(fieldname, value) in record">
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <label class="fieldLabel" translate="{{fieldname}}"> {{fieldname}} </label>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                        <span style="white-space: pre-line;" class="value detail-break">{{value}}</span>
                    </div>
                </div>

                <div class="row detailRow" ng-if="record['Soluzione']">
                    <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">
                        <label class="fieldLabel">Soluzione</label>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                        <span style="white-space: pre-line;" class="value detail-break">{{record['Soluzione']}}</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
{/literal}
