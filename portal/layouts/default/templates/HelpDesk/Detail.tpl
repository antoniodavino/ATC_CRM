{*+**********************************************************************************
* Portale Servizi al Cittadino – HelpDesk Detail layout
* Override di Portal/Detail.tpl: header full-width + row a due colonne
* (campi a sinistra col-5, tab correlati a destra col-7).
************************************************************************************}

<div class="container-fluid" ng-controller="{portal_componentjs_class($MODULE, 'DetailView_Component')}">

    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            {include file=portal_template_resolve($MODULE, "partials/DetailContentBefore.tpl")}
        </div>
    </div>

    <div class="row">
        {include file=portal_template_resolve($MODULE, "partials/DetailContent.tpl")}
        {include file=portal_template_resolve($MODULE, "partials/DetailRelatedContent.tpl")}
    </div>

    {include file=portal_template_resolve($MODULE, "partials/DetailContentAfter.tpl")}

</div>
<hr>
