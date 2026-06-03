<?php
/* Smarty version 3.1.39, created on 2026-05-15 17:00:22
  from 'C:\xampp\htdocs\ATC_CRM\portal\layouts\default\templates\Header.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '3.1.39',
  'unifunc' => 'content_6a073506562d70_25893987',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '571c2f4e739a2919c228e31fe80fbfdde12ea1ca' => 
    array (
      0 => 'C:\\xampp\\htdocs\\ATC_CRM\\portal\\layouts\\default\\templates\\Header.tpl',
      1 => 1778857195,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a073506562d70_25893987 (Smarty_Internal_Template $_smarty_tpl) {
?>
<!doctype html>
<html lang="it" ng-app="portalapp">

	<head>
		<meta charset="UTF-8">
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">

		<!-- Bootstrap Italia 2.12.1 (Bootstrap 5 bundled) -->
		<link rel="stylesheet" href="libraries/bootstrap-italia/dist/css/bootstrap-italia.min.css" type="text/css">
		<!-- Icone Tabler -->
		<link rel="stylesheet" href="libraries/tabler-icons/tabler-icons.min.css" type="text/css">
		<!-- Altre librerie -->
		<link rel="stylesheet" href="libraries/jqueryaddons/selectric/selectric.css" type="text/css" media="screen">
		<link rel="stylesheet" href="libraries/angularjsaddons/ngProgress/ngProgress.css" type="text/css" media="screen">
		<link rel="stylesheet" href="libraries/angularuiaddons/ui-select-master/src/select.css" type="text/css" media="screen">
		<link rel="stylesheet" href="layouts/<?php echo portal_layout();?>
/resources/application.css" type="text/css" media="screen">
		<link rel="stylesheet" href="layouts/<?php echo portal_layout();?>
/skins/default/styles.css" type="text/css" media="screen">
		<link rel="stylesheet" href="libraries/angularjsaddons/angular-xeditable/css/xeditable.css">

		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/jquery/jquery.min.js"><?php echo '</script'; ?>
>
		<!-- Bootstrap Italia bundle (include Bootstrap 5 JS) -->
		<!-- <?php echo '<script'; ?>
 src="libraries/bootstrap-italia/dist/js/bootstrap-italia.bundle.min.js"><?php echo '</script'; ?>
> -->
		<!-- Bootstrap 3 JS (per Angular UI Bootstrap: modal, typeahead, timepicker) -->
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/bootstrap/js/bootstrap.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/jqueryaddons/purl.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/jqueryaddons/selectric/jquery.selectric.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/jqueryaddons/slimscroll/jquery.slimscroll.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjs/angular.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjs/angular-sanitize.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularui/ui-utils.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularui/ui-bootstrap-tpls-0.12.0.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularui/ui-tinymce.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularuiaddons/ui-select-master/src/select.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjsaddons/elastic/elastic.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjsaddons/ngProgress/ngProgress.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularuiaddons/timepicker/timepicker.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjsaddons/angularjs-translate/angular-translate.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjs/directives/modelOptions/ngModelOptions.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjsaddons/angular-translate-loader-partial/angular-translate-loader-partial.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjsaddons/ngCsv/ng-csv.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="libraries/angularjsaddons/angular-xeditable/js/xeditable.min.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="layouts/<?php echo portal_layout();?>
/resources/application.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="layouts/<?php echo portal_layout();?>
/resources/components/main.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="layouts/<?php echo portal_layout();?>
/resources/components/home.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="layouts/<?php echo portal_layout();?>
/resources/components/Portal.js"><?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/javascript" src="<?php echo portal_componentjs_file($_smarty_tpl->tpl_vars['MODULE']->value);?>
"><?php echo '</script'; ?>
>

<title ng-controller="MainController">{{companyTitle}} - {{'Portal'|translate}}</title>
	</head>

	<body ng-controller="MainController" ng-cloak>
		<a href="#main-content"
		   class="visually-hidden-focusable"
		   style="position:absolute; top:0; left:0; z-index:9999; padding:8px 16px; background:#0066CC; color:#fff; font-weight:600; text-decoration:none; border-radius:0 0 4px 0;">
			Vai al contenuto principale
		</a>
		<div class="pa-tricolore-strip"></div>

		<!-- ═══════════════════════════════════════════
		     HEADER ISTITUZIONALE — Bootstrap Italia
		     ═══════════════════════════════════════════ -->
		<header class="it-header-wrapper">

			<!-- Slim header: nome ente -->
			<div class="it-header-slim-wrapper" style="font-size:0.85rem; padding: 8px 0;">
				<div class="container-xxl">
					<div class="row">
						<div class="col-12">
							<div class="it-header-slim-wrapper-content">
								
								<a class="d-none d-lg-block navbar-brand" href="/">
									{{portalConfig['ente'] || 'Comune'}}
								</a>
								
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="it-nav-wrapper">

				<!-- Center header: logo + zona utente -->
				<div class="it-header-center-wrapper" style="padding: 28px 0; min-height: 120px;">
					<div class="container-xxl">
						<div class="row">
							<div class="col-12">
								<div class="it-header-center-content-wrapper">

									<div class="it-brand-wrapper">
										<a href="index.php" style="text-decoration:none;">
											<div class="it-brand-text">
												
												<div style="font-size:2.4rem; font-weight:700; color:#fff; letter-spacing:-0.02em; line-height:1.1;">
													{{portalConfig['ente'] || 'Comune'}}
												</div>
												<div style="font-size:1rem; color:rgba(255,255,255,0.8); margin-top:4px; font-weight:300;">
													{{portalConfig.subtitle || 'Portale Servizi al Cittadino'}}
												</div>
												
											</div>
										</a>
									</div>

									<div class="it-right-zone" style="display:flex; align-items:center; gap:16px;">

										<!-- Social links -->
										<div class="d-none d-md-flex align-items-center gap-3 me-3">
											<a href="#" aria-label="Facebook" style="color:#fff; opacity:0.85;">
												<i class="ti ti-brand-facebook" style="font-size:1.3rem"></i>
											</a>
											<a href="#" aria-label="Instagram" style="color:#fff; opacity:0.85;">
												<i class="ti ti-brand-instagram" style="font-size:1.3rem"></i>
											</a>
											<a href="#" aria-label="Telegram" style="color:#fff; opacity:0.85;">
												<i class="ti ti-brand-telegram" style="font-size:1.3rem"></i>
											</a>
											<a href="#" aria-label="X" style="color:#fff; opacity:0.85;">
												<i class="ti ti-brand-x" style="font-size:1.3rem"></i>
											</a>
											<a href="#" aria-label="YouTube" style="color:#fff; opacity:0.85;">
												<i class="ti ti-brand-youtube" style="font-size:1.3rem"></i>
											</a>
										</div>

										

										<div ng-if="loginUser" class="dropdown"
											 ng-class="{'show': userMenuOpen}">
											<a href="#"
											   class="dropdown-toggle"
											   aria-label="Menu utente"
											   aria-haspopup="true"
											   aria-expanded="{{userMenuOpen}}"
											   style="color:#fff; text-decoration:none;"
											   ng-click="userMenuOpen = !userMenuOpen; $event.stopPropagation()">
												<img src="layouts/default/resources/images/user.png"
													 style="height:24px; opacity:0.9;" alt="Foto profilo utente">
											</a>
											<ul class="dropdown-menu dropdown-menu-end"
											    ng-class="{'show': userMenuOpen}">
												<li><a class="dropdown-item" href="index.php?module=PortalProfile&view=MyProfile">Profilo</a></li>
												<li><a class="dropdown-item" href="#" ng-click="changePassword()">Cambia password</a></li>
												<li><a class="dropdown-item" href="#" ng-click="logout()">Esci</a></li>
											</ul>
										</div>
										
									</div>

								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Navbar navigazione principale -->
				<div class="it-header-navbar-wrapper">
					<div class="container-xxl">
						<div class="row">
							<div class="col-12">
								
								<nav class="navbar navbar-expand-lg has-megamenu" aria-label="Navigazione principale">
									<button class="custom-navbar-toggler" type="button"
											data-bs-toggle="navbarcollapsible"
											data-bs-target="#navbarNav"
											aria-controls="navbarNav"
											aria-expanded="false"
											aria-label="Mostra/Nascondi la navigazione">
										<i class="ti ti-menu-2" style="font-size:24px; color:white;"></i>
									</button>
									<div class="navbar-collapsable" id="navbarNav">
										<div class="overlay" style="cursor:pointer"
											 onclick="document.querySelector('#navbarNav').classList.remove('expanded')"></div>
										<div class="close-div">
											<button class="btn close-menu" type="button">
												<span class="visually-hidden">Chiudi navigazione</span>
												<i class="ti ti-x" style="font-size:20px;"></i>
											</button>
										</div>
										<div class="menu-wrapper">
											<ul class="navbar-nav" ng-show="modules">
												<li class="nav-item" ng-class="{'active': isActive('Home')}">
													<a class="nav-link" href="index.php">Home</a>
												</li>
												<li class="nav-item"
													ng-repeat="module in modules|orderModulesBy:'order' track by module.name"
													ng-if="module.name !== 'ProjectTask' && module.name !== 'ProjectMilestone' && module.name !== 'ServiceContracts'"
													ng-class="{'active': isActive(module.name)}">
													<a class="nav-link" href="index.php?module={{module.name}}">{{module.uiLabel}}</a>
												</li>
											</ul>
										</div>
									</div>
								</nav>
								
							</div>
						</div>
					</div>
				</div>

			</div>
		</header>

		<!-- ═══════════════════════════════════════════
		     TEMPLATE ANGULAR (modal, typeahead, ecc.)
		     ═══════════════════════════════════════════ -->
		
		<?php echo '<script'; ?>
 type="text/ng-template" id="changePassword.template">
			<div class="modal-header">
				<button type="button" class="close" ng-click="cancel()" title="Close">&times;</button>
				<h3 class="modal-title">{{'Change Password'|translate}}</h3>
			</div>
			<form class="form-horizontal" role="form">
				<div class="modal-body">
					<div class="mb-3">
						<label class="col-sm-4 col-form-label">{{'Current Password'|translate}}</label>
						<div class="col-sm-5">
							<input ng-model="data.oldPassword" type="password" required class="form-control">
						</div>
					</div>
					<div class="mb-3">
						<label class="col-sm-4 col-form-label">{{'New Password'|translate}}</label>
						<div class="col-sm-5">
							<input ng-model="data.newPassword" type="password" required class="form-control">
						</div>
					</div>
					<div class="mb-3">
						<label class="col-sm-4 col-form-label">{{'Confirm Password'|translate}}</label>
						<div class="col-sm-5">
							<input ng-model="data.confirmPassword" type="password" required class="form-control">
							<span class="text-danger" ng-if="data.oldPassword.length && data.newPassword.length && data.confirmPassword.length && (data.newPassword!==data.confirmPassword) && (data.newPassword!==data.oldPassword)">Re-confirm your password</span>
							<span class="text-danger" ng-if="data.oldPassword.length && data.newPassword.length && (data.newPassword==data.oldPassword)">New password cannot be same as current password.</span>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button ng-if="data.oldPassword.length && data.newPassword.length && data.confirmPassword.length && (data.newPassword==data.confirmPassword) && (data.newPassword!==data.oldPassword)" class="btn btn-danger" type="button" ng-click="cancel()">{{'Cancel'|translate}}</button>
					<button ng-if="data.oldPassword.length && data.newPassword.length && data.confirmPassword.length && (data.newPassword==data.confirmPassword) && (data.newPassword!==data.oldPassword)" class="btn btn-success" type="submit" ng-click="save()">{{'Save'|translate}}</button>
				</div>
			</form>
		<?php echo '</script'; ?>
>

		<?php echo '<script'; ?>
 id="template/pagination/pagination.html" type="text/ng-template">
			<ul class="pagination">
				<li ng-if="boundaryLinks && totalPages>'10'" ng-class="{disabled: noPrevious()}" title="First Page"><a href ng-click="selectPage(1)">&laquo;</a></li>
				<li ng-if="directionLinks" ng-class="{disabled: noPrevious()}" title="Previous Page">
					<a href class="page-left" ng-click="selectPage(page - 1)"></a>
				</li>
				<li ng-repeat="page in pages track by $index" ng-class="{active: page.active}"><a href ng-click="selectPage(page.number)">{{page.text}}</a></li>
				<li ng-if="directionLinks" ng-class="{disabled: noNext()}" title="Next Page">
					<a href class="page-right" ng-click="selectPage(page + 1)"></a>
				</li>
				<li ng-if="boundaryLinks && totalPages>'10'" ng-class="{disabled: noNext()}" title="Last Page"><a href ng-click="selectPage(totalPages)">&raquo;</a></li>
			</ul>
		<?php echo '</script'; ?>
>

		<?php echo '<script'; ?>
 id="template/timepicker/popup.html" type="text/ng-template">
			<ul class="dropdown-menu" ng-style="{display: (isOpen && 'block') || 'none', top: position.top+'px', left: position.left+'px'}">
				<li ng-transclude></li>
			</ul>
		<?php echo '</script'; ?>
>

		<?php echo '<script'; ?>
 id="template/timepicker/timepicker.html" type="text/ng-template">
			<table>
				<tbody>
					<tr class="text-center">
						<td><a ng-click="incrementHours()" class="btn btn-link"><span class="glyphicon glyphicon-chevron-up"></span></a></td>
						<td>&nbsp;</td>
						<td><a ng-click="incrementMinutes()" class="btn btn-link"><span class="glyphicon glyphicon-chevron-up"></span></a></td>
						<td ng-show="showMeridian"></td>
					</tr>
					<tr>
						<td style="width:50px;" class="mb-3" ng-class="{'has-error': invalidHours}">
							<input type="text" ng-model="hours" ng-change="updateHours()" class="form-control text-center" ng-mousewheel="incrementHours()" ng-readonly="readonlyInput" maxlength="2">
						</td>
						<td>:</td>
						<td style="width:50px;" class="mb-3" ng-class="{'has-error': invalidMinutes}">
							<input type="text" ng-model="minutes" ng-change="updateMinutes()" class="form-control text-center" ng-readonly="readonlyInput" maxlength="2">
						</td>
						<td ng-show="showMeridian">
							<button type="button" class="btn btn-default text-center" ng-click="toggleMeridian()">{{meridian}}</button>
						</td>
					</tr>
					<tr class="text-center">
						<td><a ng-click="decrementHours()" class="btn btn-link"><span class="glyphicon glyphicon-chevron-down"></span></a></td>
						<td>&nbsp;</td>
						<td><a ng-click="decrementMinutes()" class="btn btn-link"><span class="glyphicon glyphicon-chevron-down"></span></a></td>
						<td ng-show="showMeridian"></td>
					</tr>
				</tbody>
			</table>
		<?php echo '</script'; ?>
>



		<!-- Override template modal AngularUI: aggiunge .show (BS5) oltre a .in (BS3) -->
		<?php echo '<script'; ?>
 type="text/ng-template" id="template/modal/window.html">
			<div tabindex="-1" role="dialog" class="modal fade"
				 ng-class="{in: animate, show: animate}"
				 ng-style="{'z-index': 1050 + index*10, display: 'block'}"
				 ng-click="close($event)">
				<div class="modal-dialog" ng-class="{'modal-sm': size == 'sm', 'modal-lg': size == 'lg'}">
					<div class="modal-content" modal-transclude></div>
				</div>
			</div>
		<?php echo '</script'; ?>
>
		<?php echo '<script'; ?>
 type="text/ng-template" id="template/modal/backdrop.html">
			<div class="modal-backdrop fade"
				 ng-class="{in: animate, show: animate}"
				 ng-style="{'z-index': 1040 + (index && 1 || 0) + index*10}">
			</div>
		<?php echo '</script'; ?>
>
		

		<!-- Indicatore caricamento globale -->
		<div ng-if="globalLoading" style="position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.3); z-index:9999; display:flex; align-items:center; justify-content:center;">
			<div style="background:white; padding:20px; border-radius:8px; text-align:center;">
				<div class="spinner-border text-primary" role="status" style="width:2rem;height:2rem;"></div>
				<p class="mt-2 mb-0">Caricamento in corso...</p>
			</div>
		</div>

		<main id="main-content" role="main" tabindex="-1" style="display:contents;">
		<div class="webapp-page">
<?php }
}
