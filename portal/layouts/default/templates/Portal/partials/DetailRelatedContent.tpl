{*+**********************************************************************************
* The contents of this file are subject to the vtiger CRM Public License Version 1.2
* ("License.txt"); You may not use this file except in compliance with the License
* The Original Code is: Vtiger CRM Open Source
* The Initial Developer of the Original Code is Vtiger.
* Portions created by Vtiger are Copyright (C) Vtiger.
* All Rights Reserved.
************************************************************************************}

{literal}
<div ng-if="splitContentView" class="col-lg-7 col-md-7 col-sm-12 col-xs-12 rightEditContent">

    <ul class="nav nav-tabs" style="margin-bottom:12px;"
        role="tablist">
        <li class="nav-item"
            ng-repeat="relatedModule in relatedModules track by relatedModule.name"
            ng-if="relatedModule.value"
            role="presentation">
            <a class="nav-link"
               role="tab"
               ng-class="{'active': selection === relatedModule.name}"
               ng-attr-id="tab-hdr-{{relatedModule.name}}"
               ng-attr-aria-controls="tab-panel-{{relatedModule.name}}"
               ng-attr-aria-selected="{{selection === relatedModule.name ? 'true' : 'false'}}"
               ng-attr-tabindex="{{selection === relatedModule.name ? '0' : '-1'}}"
               ng-click="selectedTab(relatedModule.name)"
               href="javascript:void(0)">
                <strong translate="{{relatedModule.uiLabel}}">{{relatedModule.uiLabel}}</strong>
            </a>
        </li>
    </ul>

    <div class="tab-content">

        <div role="tabpanel"
             id="tab-panel-ModComments"
             aria-labelledby="tab-hdr-ModComments"
             ng-attr-tabindex="{{selection === 'ModComments' ? '0' : '-1'}}"
             ng-show="selection === 'ModComments'">
{/literal}
            {include file="Portal/partials/CommentContent.tpl"}
{literal}
        </div>

        <div role="tabpanel"
             id="tab-panel-History"
             aria-labelledby="tab-hdr-History"
             ng-attr-tabindex="{{selection === 'History' ? '0' : '-1'}}"
             ng-show="selection === 'History'">
{/literal}
            {include file="Portal/partials/UpdatesContent.tpl"}
{literal}
        </div>

        <div role="tabpanel"
             id="tab-panel-ProjectTask"
             aria-labelledby="tab-hdr-ProjectTask"
             ng-attr-tabindex="{{selection === 'ProjectTask' ? '0' : '-1'}}"
             ng-show="selection === 'ProjectTask'">
{/literal}
            {include file="Project/partials/ProjectTaskContent.tpl"}
{literal}
        </div>

        <div role="tabpanel"
             id="tab-panel-ProjectMilestone"
             aria-labelledby="tab-hdr-ProjectMilestone"
             ng-attr-tabindex="{{selection === 'ProjectMilestone' ? '0' : '-1'}}"
             ng-show="selection === 'ProjectMilestone'">
{/literal}
            {include file="Project/partials/ProjectMilestoneContent.tpl"}
{literal}
        </div>

        <div role="tabpanel"
             id="tab-panel-Documents"
             aria-labelledby="tab-hdr-Documents"
             ng-attr-tabindex="{{selection === 'Documents' ? '0' : '-1'}}"
             ng-show="selection === 'Documents'">
{/literal}
            {include file="Documents/partials/RelatedDocumentsContent.tpl"}
{literal}
        </div>

    </div>
</div>
{/literal}
