<?php
/* Smarty version 3.1.39, created on 2026-05-27 12:34:28
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\HelpDesk\partials\DetailContent.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a16c8b45a3230_97880499',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6d9982b3fb9b2ff7a7ec0c96c3fbeef5e59be1b4' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\HelpDesk\\partials\\DetailContent.tpl',
      1 => 1779878045,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a16c8b45a3230_97880499 (Smarty_Internal_Template $_smarty_tpl) {
?>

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

<?php }
}
