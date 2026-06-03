/*+***********************************************************************************
 * The contents of this file are subject to the vtiger CRM Public License Version 1.2
 * ("License.txt"); You may not use this file except in compliance with the License
 * The Original Code is: Vtiger CRM Open Source
 * The Initial Developer of the Original Code is Vtiger.
 * Portions created by Vtiger are Copyright (C) Vtiger.
 * All Rights Reserved.
 *************************************************************************************/

function HelpDesk_IndexView_Component($scope, $api, $webapp, $modal, sharedModalService, $translatePartialLoader, $rootScope, $http, $translate) {

	if ($translatePartialLoader !== undefined) {
		$translatePartialLoader.addPart('home');
		$translatePartialLoader.addPart('HelpDesk');
	}

	var availableModules = getLocalModules();
	var currentModule = 'HelpDesk';
	//set creatable true
	if (availableModules !== null && availableModules[ currentModule ] !== undefined) {
		$scope.isCreatable = availableModules[ currentModule ].create;
		$scope.filterPermissions = availableModules[currentModule].recordvisibility;
	}
	angular.extend(this, new Portal_IndexView_Component($scope, $api, $webapp, sharedModalService));
	$scope.exportEnabled = false;
	$scope.$on('serviceHelpDesk', function () {
		window.location.href = "index.php?module=HelpDesk&status=Open";
	});

	$scope.$on('editRecordModalHelpDesk.Template', function () {
		$modal.open({
			templateUrl: 'editRecordModalHelpDesk-index.template',
			controller: HelpDesk_EditView_Component,
			backdrop: 'static',
			size: 'lg',
			keyboard: 'false',
			resolve: {
				record: function () {
					return {};
				},
				api: function () {
					return $api;
				},
				webapp: function () {
					return $webapp;
				},
				module: function () {
					return 'HelpDesk';
				},
				language: function () {
					return $scope.$parent.language;
				},
				editStatus: function () {
					return false;
				}
			}
		});
	});

	var url = purl();
	var status = url.param('status');
	var loadStatus = '';
	$scope.activateStatusElement = false;
	if (status !== undefined && status === 'Open') {
		loadStatus = 'Open';
	}

	if (loadStatus !== undefined && loadStatus !== '') {
		$scope.loadOpenStatus = true;
		var stateObject = {};
		var title = "Portal";
		var newUrl = "index.php?module=HelpDesk";
		history.pushState(stateObject, title, newUrl);
		localStorage.setItem('currentStatus', JSON.stringify({
			"label": "Open",
			"value": "Open"
		}));
	}
	$scope.isCreateable = true;
	$scope.viewLoading = false;

	$scope.$watch('searchQ.ticketstatus', function (nvalue, ovalue) {
		if (nvalue !== ovalue) {
			localStorage.setItem('currentStatus', JSON.stringify($scope.searchQ.ticketstatus));
			$scope.loadRecords();
			$scope.currentPage = 1;
		}
	});

	$scope.create = function () {
		var modalInstance = $modal.open({
			templateUrl: 'editRecordModalHelpDesk-index.template',
			controller: HelpDesk_EditView_Component,
			backdrop: 'static',
			keyboard: 'false',
			size: 'lg',
			resolve: {
				record: function () {
					return {};
				},
				api: function () {
					return $api;
				},
				webapp: function () {
					return $webapp;
				},
				module: function () {
					return $scope.module;
				},
				language: function () {
					return $scope.$parent.language;
				},
				editStatus: function () {
					return false;
				}
			}
		});
	}


	$scope.loadRecords = function (pageNo) {
		$scope.viewLoading = true;
		$scope.module = 'HelpDesk';
		var language = $scope.$parent.language;
		var params = {};
		$scope.itemsPerPage = 10;
		if ($scope.searchQ.onlymine) {
			$scope.searchQ.mode = 'mine';
		} else {
			$scope.searchQ.mode = 'all';
		}

		var filter = {};
		if ($scope.searchQ.ticketstatus !== undefined) {
			if ($scope.searchQ.ticketstatus.value.toUpperCase() !== 'ALL') {
				filter = {
					'ticketstatus': $scope.searchQ.ticketstatus.value
				}
			}
		}
		if ($scope.sortParams === undefined) {
			params = {
				'mode': $scope.searchQ.mode,
				'page': pageNo
			}
		} else if ($scope.sortParams !== undefined) {
			params = $scope.sortParams;
		}
		$api.get($scope.module + '/FetchRecords', {
			q: params,
			filter: filter,
			label: 'HelpDesk',
			language: language
		})
				.success(function (result) {
					$scope.pageInitialized = true;
					var availableModules = getLocalModules() || {};
					var currentModule = 'HelpDesk';
					var ptitleLabel = (availableModules[ currentModule ] || {}).uiLabel || 'HelpDesk';
					$scope.ptitle = ptitleLabel
					$scope.headers = result.headers;
					$scope.records = result.records;
					$scope.totalPages = result.count;
					$scope.edits = result.editLabels;
					$scope.viewLoading = false;
				});
	}

	var ticketStatuses = [];
	$scope.loadValues = function () {
		var language = $scope.$parent.language;
		if ($scope.module === 'HelpDesk') {
			$api.get($scope.module + '/DescribeModule', {
				language: language
			})
					.success(function (structure) {

						var describeStructure = structure.describe ? structure.describe.fields : [];
						if (structure.describe === undefined && structure.message === 'Contacts module is disabled') {
							alert("Contacts module has been disabled.");
							localStorage.clear();
							window.location.href = "index.php?module=Portal&view=Logout";
						}
						var k = true;
						angular.forEach(describeStructure, function (field) {
							if (k) {
								if (field.name === 'ticketstatus') {
									$scope.ticketStatus = field.type.picklistValues;
									k = false;
								}
							}
						})
						var all = {
							"label": $translate.instant('All Tickets'),
							"value": "all"
						};
						if ($scope.ticketStatus !== undefined) {
							$scope.ticketStatus.unshift(all);
							$scope.searchQ.ticketstatus = $scope.ticketStatus[ 0 ];
							if (localStorage.getItem('currentStatus') !== undefined) {
								$scope.currentStatus = getLocalItem('currentStatus');
								if ($scope.currentStatus !== null && loadStatus == 'Open') {
									var existingStatusLabel = $scope.currentStatus.label;
									var existingStatusValue = $scope.currentStatus.value;
								} else {
									var existingStatusLabel = $translate.instant('All Tickets');
									var existingStatusValue = "all";
								}
								var continueLoop = true;
								angular.forEach($scope.ticketStatus, function (status, i) {
									if (continueLoop) {
										if (status.value === existingStatusValue) {
											continueLoop = false;
											$scope.searchQ.ticketstatus = $scope.ticketStatus[ i ];
										}
									}
								})
							}
							$scope.activateStatus = true;
							if ($scope.loadOpenStatus) {
								$scope.searchQ.ticketstatus = $scope.ticketStatus[ 1 ];
							}
						} else {
							$scope.activateStatus = false;
							$scope.searchQ.ticketstatus = {
								"label": $translate.instant('All Tickets'),
								"value": "all"
							};
						}
					})
		}
	}
	$scope.status = [];
	ticketStatuses = $scope.loadValues();

	$scope.pageChanged = function (pageNo) {
		$scope.loadPage = pageNo - 1;
		if ($scope.sortParams !== undefined) {
			$scope.sortParams.page = pageNo - 1;
			$scope.loadRecords();
		} else {
			$scope.loadRecords(pageNo - 1);
		}
	}

	$scope.setSortOrder = function (header) {
		var order = 'ASC';
		if (header == $scope.OrderBy) {
			$scope.reverse = !$scope.reverse;
		}
		if ($scope.reverse && $scope.OrderBy !== undefined) {
			order = 'DESC';
		}
		$scope.OrderBy = header;
		var params = {
			'page': $scope.currentPage - 1,
			'mode': $scope.searchQ.mode,
			'order': order,
			'orderBy': $scope.edits[ header ]
		}
		if ($scope.loadPage !== undefined) {
			params.page = $scope.loadPage;
		}
		$scope.sortParams = params;
		$scope.loadRecords();
	}

	$scope.exportRecords = function (module) {
		$scope.csvHeaders = [];
		$scope.filename = $scope.ptitle;
		if ($scope.searchQ.ticketstatus.label !== undefined) {
			$scope.filename = $scope.ptitle + '_' + $scope.searchQ.ticketstatus.label;
		}
		var params1 = {};
		var filter = {};
		var language = $scope.$parent.language;
		params1 = {
			'mode': $scope.searchQ.mode
		}
		if ($scope.searchQ.ticketstatus.value.toUpperCase() !== 'ALL') {
			filter = {
				'ticketstatus': $scope.searchQ.ticketstatus.value
			}
		}
		angular.forEach($scope.headers, function (header) {
			if (header !== 'id') {
				$scope.csvHeaders.push(header);
			}
		})
		return $http.get('index.php?module=' + module + '&api=ExportRecords', {
			params: {
				q: params1,
				filter: filter,
				label: 'HelpDesk'
			}
		})
				.then(function (response) {
					return response.data.result.records;
				});

	}

	// â”€â”€ 3-Tab unified page â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
	$scope.activeTab = 'services';

	$scope.setTab = function(tab) {
		$scope.activeTab = tab;
		if (tab === 'tickets') {
			$scope.loadRecords(0);
		}
		if (tab === 'appointments' && !$scope.bk.loaded) {
			$scope.loadMyBookings();
		}
	};

	// Tab 1 â€“ service catalog
	$scope.svc = { loading: false, flatServices: [], activeCategory: 'Tutti' };

	$scope.setCategory = function(cat) {
		$scope.svc.activeCategory = cat;
		$scope.svc.filteredServicesList = $scope.filteredServices();
	};

	$scope.filteredServices = function() {
		if ($scope.svc.activeCategory === 'Tutti') return $scope.svc.flatServices;
		return $scope.svc.flatServices.filter(function(s) {
			return (s.category || s._category_all) === $scope.svc.activeCategory;
		});
	};

	$scope.getCategories = function() {
		var cats = ['Tutti'], seen = {};
		angular.forEach($scope.svc.flatServices, function(s) {
			var c = s.category || s._category_all;
			if (c && !seen[c]) { seen[c] = true; cats.push(c); }
		});
		return cats;
	};

	$scope.countByCategory = function(cat) {
		if (cat === 'Tutti') return $scope.svc.flatServices.length;
		return $scope.svc.flatServices.filter(function(s) {
			return (s.category || s._category_all) === cat;
		}).length;
	};

	if ($http) {
		$scope.svc.loading = true;
		$http.get('index.php', {
			params: { module: 'HelpDesk', api: 'GetServiceConfig', id: 'all' }
		}).success(function(data) {
			$scope.svc.loading = false;
			var services = (data && data.result) ? data.result : [];
			var flat = [];
			angular.forEach(services, function(s) {
				s._category_all = s.category || 'Altro';
				if (s.icon && s.icon.indexOf('ti-') !== 0) { s.icon = 'ti-' + s.icon; }
				flat.push(s);
			});
			flat.push({
				id: '_appointment', category: 'Appuntamenti', _category_all: 'Appuntamenti',
				icon: 'ti-calendar-event', title: 'Prenota Appuntamento',
				description: 'Prenota un appuntamento presso gli uffici comunali',
				_href: 'index.php?module=HelpDesk&view=BookAppointment'
			});
			$scope.svc.flatServices = flat;
			$scope.svc.categoriesList = $scope.getCategories();
			$scope.svc.countByCat = {};
			$scope.svc.categoriesList.forEach(function(cat) {
				$scope.svc.countByCat[cat] = $scope.countByCategory(cat);
			});
			$scope.svc.filteredServicesList = flat;
		}).error(function() { $scope.svc.loading = false; });
	}

	// Tab 3 â€“ my bookings
	$scope.bk = { loading: false, loaded: false, items: [], cancelTarget: null, cancelling: false };

	$scope.loadMyBookings = function() {
		if (!$http) return;
		$scope.bk.loading = true;
		$http.get('index.php', {
			params: { module: 'HelpDesk', api: 'GetMyBookings' },
			skipInterceptor: true
		}).success(function(data) {
			var items = (data && data.result) ? data.result : [];
			items.forEach(function(b) {
				b.statusClass = $scope.bookingStatusClass(b.booking_status);
				b.statusLabel = $scope.bookingStatusLabel(b.booking_status);
			});
			$scope.bk.items  = items;
			$scope.bk.loaded = true;
			$scope.bk.loading = false;
		}).error(function() { $scope.bk.loading = false; });
	};

	$scope.askCancelBooking = function(booking) {
		$scope.bk.cancelTarget = booking;
	};

	$scope.dismissCancel = function() {
		$scope.bk.cancelTarget = null;
	};

	$scope.confirmCancelBooking = function() {
		var booking = $scope.bk.cancelTarget;
		if (!booking || !$http) return;
		$scope.bk.cancelling = true;
		$http.get('index.php', {
			params: {
				module: 'HelpDesk',
				api: 'CancelBooking',
				booking_id: booking.booking_id,
				ticket_id: booking.ticket_ws_id
			}
		}).success(function(data) {
			$scope.bk.cancelling  = false;
			$scope.bk.cancelTarget = null;
			if (data && data.result && data.result.success) {
				$scope.bk.items = $scope.bk.items.filter(function(b) {
					return b.booking_id !== booking.booking_id;
				});
			}
		}).error(function() {
			$scope.bk.cancelling  = false;
			$scope.bk.cancelTarget = null;
		});
	};

	$scope.bookingStatusLabel = function(status) {
		if (status === 'confirmed') return 'Confermato';
		if (status === 'pending')   return 'In attesa';
		if (status === 'cancelled') return 'Annullato';
		return status;
	};

	$scope.bookingStatusClass = function(status) {
		if (status === 'confirmed') return 'label-success';
		if (status === 'pending')   return 'label-warning';
		if (status === 'cancelled') return 'label-default';
		return 'label-default';
	};
}

function HelpDesk_DetailView_Component($scope, $api, $webapp, $translatePartialLoader, sharedModalService, $modal, $http) {
	$scope.module = 'HelpDesk';
	if ($translatePartialLoader !== undefined) {
		$translatePartialLoader.addPart('home');
		$translatePartialLoader.addPart('HelpDesk');
		$translatePartialLoader.addPart('Documents');
	}
	$scope.documentsEnabled = false;
	//Enable or disable edit button
	var availableModules = getLocalModules() || {};
	var currentModule = $scope.module;
	$scope.isEditable = availableModules[currentModule] ? availableModules[currentModule].edit : false;
	angular.extend(this, new Portal_DetailView_Component($scope, $api, $webapp));
	$scope.loadRecord();
	$scope.$watch('HelpDeskStatus', function (nvalue, ovalue) {
		$scope.closeButtonDisabled = false;
		if (nvalue != ovalue) {
			if (nvalue.toUpperCase() != 'CLOSED') {
				$scope.isCommentCreateable = true;
				$scope.closeButtonDisabled = true;
			}
		}
	});

	$scope.$on('editRecordModalDocuments.Template', function () {
		$modal.open({
			templateUrl: 'editRecordModalDocuments.template',
			controller: Documents_EditView_Component,
			backdrop: 'static',
			keyboard: 'false',
			resolve: {
				record: function () {
					return {
						'parentId': $scope.id,
						'parentModule': $scope.module
					};
				},
				api: function () {
					return $api;
				},
				webapp: function () {
					return $webapp;
				},
				module: function () {
					return 'Documents';
				}
			}
		});
	});

	$scope.close = function () {
		var params = {
			'ticketstatus': 'Closed'
		}
		$api.post($scope.module + '/SaveRecord', {
			record: params,
			recordId: $scope.id
		})
				.success(function (savedRecord) {
					if (savedRecord.record !== undefined) {
						// Update client data-structure to reflect Closed status.
						var recordStatus = savedRecord.record.ticketstatus;
						$scope.HelpDeskStatus = recordStatus;
						var statusField = $scope.edits[ 'ticketstatus' ];
						$scope.record[ statusField ] = $scope.HelpDeskCloseLabel;
						$scope.closeButtonDisabled = false;
						$scope.isCommentCreateable = (recordStatus.toUpperCase() != 'CLOSED');
					} else {
						alert("Mandatory fields are missing," + savedRecord.message + '.');
					}
				});
	}


	$scope.selectedTab = function (selected) {
		$scope.selection = selected;
	}



	$scope.attachDocument = function (module, action) {
		var actionConfig = {
			'LBL_ADD_DOCUMENT': 'Documents'
		};
		if (actionConfig.hasOwnProperty(action)) {
			sharedModalService.prepForModal(actionConfig[ action ]);
		}
	}

	$scope.edit = function (module, id) {
		var modalInstance = $modal.open({
			templateUrl: 'editRecordModalHelpDesk.template',
			controller: HelpDesk_EditView_Component,
			backdrop: 'static',
			keyboard: 'false',
			size: 'lg',
			resolve: {
				record: function () {
					return $scope.record;
				},
				api: function () {
					return $api;
				},
				webapp: function () {
					return $webapp;
				},
				module: function () {
					return $scope.module;
				},
				language: function () {
					return $scope.$parent.language;
				},
				editStatus: function () {
					return true;
				}
			}
		});

	}

	$scope.aptmOpen = function () {
		$modal.open({
			templateUrl: 'aptmModalHelpDesk.template',
			controller: HelpDesk_AptmModal_Component,
			backdrop: 'static',
			keyboard: false,
			size: 'lg',
			resolve: {
				ticketId: function () { return $scope.id; },
				aptmHttp: function () { return $http; }
			}
		}).result.then(function (result) {
			if (!result) return;
			if (result.action === 'moved') {
				if ($scope.header) $scope.record[$scope.header] = result.newTitle;
				$scope.loadCommunications();
			} else if (result.action === 'cancelled') {
				var statusField = $scope.edits && $scope.edits['ticketstatus'];
				if (statusField) $scope.record[statusField] = 'Annullato';
				$scope.closeButtonDisabled = false;
				$scope.loadCommunications();
			}
		}, function () { /* dismissed */ });
	};

	// â”€â”€ Communications â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
	$scope.comms = { loading: false, error: null, list: [], acting: false, actionError: null };

	$scope.loadCommunications = function () {
		if (!$scope.id) return;
		$scope.comms.loading = true;
		$scope.comms.error   = null;
		$http.get('index.php', {
			skipInterceptor: true,
			params: { module: 'ATCAgenda', api: 'GetCommunications', ticket_id: $scope.id }
		}).success(function (data) {
			$scope.comms.loading = false;
			// Il framework portale avvolge ogni risposta in {success:true, result:{...}}
			var inner = data && data.result;
			if (inner && inner.success) {
				$scope.comms.list = inner.communications || [];
			} else {
				$scope.comms.error = (inner && inner.error) ? inner.error : 'Errore caricamento comunicazioni';
			}
		}).error(function () {
			$scope.comms.loading = false;
			$scope.comms.error   = 'Errore di rete';
		});
	};

	$scope.commsAccept = function (commId, slotId) {
		// Feedback ottimistico immediato: blocca i pulsanti e marca lo slot cliccato
		var comm = null;
		for (var i = 0; i < $scope.comms.list.length; i++) {
			if ($scope.comms.list[i].id == commId) { comm = $scope.comms.list[i]; break; }
		}
		$scope.comms.acting      = true;
		$scope.comms.actionError = null;
		if (comm) comm._pendingSlotId = slotId;

		$http.post('index.php?module=ATCAgenda&api=AcceptSlot', {
			comm_id:   commId,
			slot_id:   slotId,
			ticket_id: $scope.id
		}).success(function (data) {
			$scope.comms.acting = false;
			var inner = data && data.result;
			if (inner && inner.success) {
				$scope.loadCommunications();
			} else {
				if (comm) comm._pendingSlotId = null; // rollback
				$scope.comms.actionError = (inner && inner.error) ? inner.error : 'Operazione fallita';
			}
		}).error(function () {
			$scope.comms.acting      = false;
			if (comm) comm._pendingSlotId = null; // rollback
			$scope.comms.actionError = 'Errore di rete';
		});
	};

	$scope.commsReject = function (commId) {
		$scope.comms.acting      = true;
		$scope.comms.actionError = null;
		$http.post('index.php?module=ATCAgenda&api=RejectSlot', {
			comm_id:   commId,
			ticket_id: $scope.id
		}).success(function (data) {
			$scope.comms.acting = false;
			var inner = data && data.result;
			if (inner && inner.success) {
				$scope.loadCommunications();
			} else {
				$scope.comms.actionError = (inner && inner.error) ? inner.error : 'Operazione fallita';
			}
		}).error(function () {
			$scope.comms.acting      = false;
			$scope.comms.actionError = 'Errore di rete';
		});
	};

	// Carica comunicazioni al rendering del dettaglio (solo per Appuntamento)
	$scope.$watch('record', function (rec) {
		if (rec && rec['Categoria'] === 'Appuntamento') {
			$scope.loadCommunications();
		}
	}, false);
}

window.module.factory('AppointmentService', function($http) {

	function fmtDate(d) {
		var y = d.getFullYear(), m = ('0'+(d.getMonth()+1)).slice(-2), dd = ('0'+d.getDate()).slice(-2);
		return y + '-' + m + '-' + dd;
	}

	function dayLabel(dateStr) {
		var d = new Date(dateStr + 'T00:00:00');
		return {
			weekday: ['dom','lun','mar','mer','gio','ven','sab'][d.getDay()],
			dayNum:  d.getDate(),
			month:   ['gen','feb','mar','apr','mag','giu','lug','ago','set','ott','nov','dic'][d.getMonth()]
		};
	}

	function loadResources(scope, agendaTypeCode, onLoaded) {
		scope.atc.loadingResources = true;
		$http.get('index.php', { params: { module: 'ATCAgenda', api: 'GetResources', agenda_type_code: agendaTypeCode }, skipInterceptor: true })
			.then(function(res) {
				scope.atc.loadingResources = false;
				scope.atc.resources = (res.data && res.data.success && Array.isArray(res.data.result)) ? res.data.result : [];
				if (onLoaded) onLoaded();
			}, function() { scope.atc.loadingResources = false; });
	}

	function loadSlots(scope, resourceId) {
		var today  = new Date();
		var dateTo = new Date(today.getTime() + 30 * 24 * 3600 * 1000);
		scope.atc.loadingSlots = true;
		scope.atc.slotsLoaded  = false;
		$http.get('index.php', { params: {
			module: 'ATCAgenda', api: 'GetSlots',
			resource_id: resourceId,
			date_from: fmtDate(today), date_to: fmtDate(dateTo)
		}, skipInterceptor: true }).then(function(res) {
			scope.atc.loadingSlots = false;
			scope.atc.slotsLoaded  = true;
			var slots = (res.data && res.data.success && Array.isArray(res.data.result)) ? res.data.result : [];
			var byDay = {}, order = [];
			angular.forEach(slots, function(s) {
				var dk = s.slot_start.substring(0, 10);
				if (!byDay[dk]) { byDay[dk] = []; order.push(dk); }
				byDay[dk].push(angular.extend({}, s, {
					timeFrom: s.slot_start.substring(11, 16),
					timeTo:   s.slot_end.substring(11, 16)
				}));
			});
			scope.atc.days = [];
			angular.forEach(order, function(dk) {
				var lbl = dayLabel(dk);
				scope.atc.days.push({ date: dk, weekday: lbl.weekday, dayNum: lbl.dayNum, month: lbl.month, slots: byDay[dk] });
			});
		}, function() { scope.atc.loadingSlots = false; });
	}

	return { loadResources: loadResources, loadSlots: loadSlots };
});

// ── Service wizard → CRM picklist mapping ────────────────────────────────────
var _SRV_MAP = {
	'Anagrafe':    'Anagrafe e Stato Civile',
	'Tributi':     'Tributi e finanze',
	'Scuola':      'Sociale e servizi',
	'Trasparenza': 'Trasparenza e Accesso Atti',
	'Sociale':     'Sociale e servizi',
	'Edilizia':    'Pianificazione urbana',
	'Lavoro':      'Sociale e servizi'
};
var _CAT_MAP = {
	'certificato_anagrafico': 'Certificati e Autentiche',
	'cambio_residenza':       'Residenza',
	'carta_identita':         'Identità',
	'contestazione_tari':     'TARI',
	'iscrizione_mensa':       "Iscrizione nidi d'infanzia",
	'iscrizione_asilo_nido':  "Iscrizione nidi d'infanzia",
	'accesso_atti':           'Accesso atti',
	'contributi_sociali':     'Contributi affitto 2019 / 2020',
	'cila_scia':              'Patrimonio edilizio',
	'orientamento_lavoro':    'Nuove autorizzazioni servizi'
};

// ── Cascade taxonomy maps (mirrors modules/HelpDesk/resources/Edit.js) ──────
var _S2C = {
	'Ambiente': ['Servizio di igiene urbana','Servizio di raccolta differenziata porta-a-porta','Servizio di raccolta differenziata stradale','Manutenzione verde pubblico','Randagismo e tutela del benessere animale','Segnalazione presenza eternit','Segnalazione micro discariche','Segnalazione possibile evasione TARI','Altro'],
	'Pianificazione urbana': ['Abusi edilizi','Altro'],
	'Anagrafe e Stato Civile': ['Anagrafe','Residenza','Certificati e Autentiche','Identità','Autocertificazione','Altri'],
	'Stato civile': ['DAT','Separazioni e divorzi'],
	'Lavori pubblici': ['Strade','Arredo urbano','Rete idrica','Rete fognaria','Patrimonio edilizio','Autobotte'],
	'Sociale e servizi': ["Iscrizione nidi d'infanzia",'Autorizzazioni strutture socio-assistenziali','Contributi affitto 2019 / 2020','Nuove autorizzazioni servizi','Altro'],
	'Tributi e finanze': ['TARI','IMU / ICI / TASI','Documenti fiscali','Canone unico patrimoniale','Occupazione suolo pubblico','Pubblicità','Altro'],
	'Servizio idrico integrato': ['Allaccio temporaneo','Rateizzazione','Autolettura','Cessazione','Nuovo allaccio','Spostamento contatore','Trasformazione','Voltura','Accesso atti','Altro'],
	'Stato civile – Eventi vita': ['Nascita','Matrimonio','Cittadinanza','Decesso'],
	'Elettorale': ['Liste elettorali','Albi','Altro'],
	'Decentramento': ['Pineta Zerbi – Tremulini – Eremo','Santa Caterina – San Brunello – Vito','Sbarre – Gebbione','Catona – Salice – Rosalì – Villa San Giuseppe','Gallico – Sambatello','Archi','Canavò – Mosorrofa – Cataforio','Ravagnese','Gallina','Pellaro'],
	'Anagrafe': ['Certificato Anagrafico','Cambio di Residenza','Carta d\'Identità Elettronica'],
	'Tributi': ['Contestazione Avviso TARI'],
	'Scuola': ['Iscrizione Mensa Scolastica','Iscrizione Asilo Nido'],
	'Trasparenza': ['Accesso agli Atti'],
	'Sociale': ['Contributi e Agevolazioni Sociali'],
	'Edilizia': ['CILA / SCIA Edilizia'],
	'Lavoro': ['Orientamento al Lavoro']
};
var _C2S1 = {
	'Servizio di raccolta differenziata porta-a-porta': ['utenza domestica','utenza non domestica'],
	'Servizio di raccolta differenziata stradale': ['utenza domestica','utenza non domestica'],
	'Anagrafe': ['Donazione organi e tessuti','Registro Unioni Civili'],
	'Residenza': ['Trasferimento residenza nel comune','Iscrizione cittadini extra UE','Iscrizione cittadini UE','Cambio abitazione nel comune','Certificato di residenza','Permesso di soggiorno','Trasferimento residenza all\'estero'],
	'Certificati e Autentiche': ['Imposta bollo certificati','Autenticazione firme','Passaggio proprietà veicoli','Nuove regole certificati','Autenticazione copie documenti'],
	'Identità': ['Carta identità residenti','Carta identità AIRE','Proroga carte identità','Carta identità non residenti'],
	'Autocertificazione': ["Cos'è l'autocertificazione",'Dichiarazioni autocertificabili'],
	'Altri': ['Servizi demografici a domicilio','AIRE','Altro'],
	'DAT': ['Deposizioni anticipate di trattamento'],
	'Separazioni e divorzi': ['Separazione','Negoziazione assistita','Matrimonio nullo (Sacra Rota)','Riconciliazione','Divorzio','Divorzio estero'],
	'Strade': ['Ripristino buche','Ripristino marciapiede','Messa in sicurezza strade','Ripristino pavimentazione','Ripristino griglie'],
	'Rete idrica': ['Servizio insufficiente','Perdita idrica','Mancanza acqua','Altro'],
	'Rete fognaria': ['Pozzetto stradale','Depuratore','Altro'],
	'Patrimonio edilizio': ['Impermeabilizzazione','Opere murarie','Pittura','Impianto elettrico','Autospurgo','Impianto idraulico','Altro'],
	'Autobotte': ['Richiesta autobotte','Altro'],
	'TARI': ['Calcolo TARI','Dichiarazione TARI','Rateizzazione','Istanza autotutela'],
	'IMU / ICI / TASI': ['Dichiarazione IMU','Inagibilità immobili','Agevolazioni','Comodato gratuito','Istanza autotutela','Rimborso'],
	'Documenti fiscali': ['F24','F24 semplificato','Dichiarazione ENC','Accesso atti'],
	'Canone unico patrimoniale': ['Download bolletta'],
	'Occupazione suolo pubblico': ['Istanza autotutela','Accesso atti'],
	'Pubblicità': ['Dichiarazione temporanea','Variazioni/cessazioni','Autotutela','Accesso atti'],
	'Nascita': ['Dichiarazione nascita','Adozioni','Correzioni atti','Certificazioni nascita','Correzione prenome','Riconoscimento figlio'],
	'Matrimonio': ['Certificazioni','Unioni civili','Pubblicazioni'],
	'Cittadinanza': ['Modalità acquisizione'],
	'Decesso': ['Dichiarazione decesso'],
	'Liste elettorali': ['Diritto di voto','Diritto UE','Iscrizione liste'],
	'Albi': ['Scrutatori','Presidenti seggio','Giudici popolari'],
	'Elettorale|Altro': ['Tessera elettorale','Voto cittadini AIRE','Leva militare'],
	'Pineta Zerbi – Tremulini – Eremo': ['Servizi','Contatti'],
	'Santa Caterina – San Brunello – Vito': ['Servizi','Contatti'],
	'Sbarre – Gebbione': ['Servizi','Contatti'],
	'Catona – Salice – Rosalì – Villa San Giuseppe': ['Servizi','Contatti'],
	'Gallico – Sambatello': ['Servizi','Contatti'],
	'Archi': ['Servizi','Contatti'],
	'Canavò – Mosorrofa – Cataforio': ['Servizi','Contatti'],
	'Ravagnese': ['Servizi','Contatti'],
	'Gallina': ['Servizi','Contatti'],
	'Pellaro': ['Servizi','Contatti'],
	'Certificato Anagrafico': ['Certificato di residenza','Stato di famiglia','Certificato di nascita','Certificato di cittadinanza','Certificato di matrimonio','Certificato di esistenza in vita'],
	'Cambio di Residenza': ['Stesso comune','Altro comune italiano','Dall\'estero'],
	'Carta d\'Identità Elettronica': ['Primo rilascio','Rinnovo','Sostituzione per deterioramento','Sostituzione per smarrimento o furto'],
	'Contestazione Avviso TARI': ['Errata superficie catastale','Applicazione tariffa errata','Agevolazione non applicata','Immobile non occupato','Doppia imposizione','Altro motivo'],
	'Iscrizione Mensa Scolastica': ['Nido d\'infanzia','Scuola dell\'infanzia','Scuola primaria'],
	'Iscrizione Asilo Nido': ['Nido Centrale','Nido Quartiere Est','Nido Quartiere Ovest','Nessuna preferenza struttura'],
	'Accesso agli Atti': ['Delibera / Determinazione','Atti edilizi / urbanistici','Atti anagrafici / stato civile','Contratti e convenzioni','Verbali di gara / commissione','Altro documento amministrativo'],
	'Contributi e Agevolazioni Sociali': ['Contributo affitto','Bonus utenze','Sostegno alimentare','Contributo per disabilità','Fondo di solidarietà','Altra agevolazione sociale'],
	'CILA / SCIA Edilizia': ['CILA - Manutenzione straordinaria','CILA - Restauro conservativo','CILA - Opere interne','SCIA - Ristrutturazione lieve','SCIA - Ristrutturazione pesante','SCIA - Cambio destinazione d\'uso','Super-SCIA'],
	'Orientamento al Lavoro': ['Colloquio di orientamento','Revisione CV','Consulenza imprenditoria','Informazioni tirocini']
};
function _getS1Children(srvVal, catVal) {
	return _C2S1[srvVal + '|' + catVal] || _C2S1[catVal] || [];
}

function HelpDesk_EditView_Component($scope, $modalInstance, record, api, webapp, module, $timeout, $translatePartialLoader, language, $filter, $http, editStatus, AppointmentService) {

	$scope.data = {};
	$scope.datemodel = {};
	$scope.timemodel = {};
	$scope.editRecord = angular.copy(record);

	// Cascade: Servizio → Categoria → Sottocategoria
	$scope.czrmServizioOptions     = [];
	$scope.czrmAllCategoriaOptions = [];
	$scope.czrmAllS1Options        = [];
	$scope.czrmCategoriaOptions    = [];
	$scope.czrmS1Options           = [];

	$scope.$watch('data.czrm_servizio', function (val) {
		// In edit mode don't reset saved values — watches fire after the async
		// DescribeModule callback and would overwrite already-loaded record data.
		if (!editStatus) {
			$scope.data.czrm_categoria       = '';
			$scope.data.czrm_sottocategoria1 = '';
			$scope.czrmS1Options             = [];
		}
		var cats = val ? (_S2C[val] || []) : [];
		$scope.czrmCategoriaOptions = cats.length
			? $scope.czrmAllCategoriaOptions.filter(function (o) { return cats.indexOf(o.value) !== -1; })
			: [];
	});
	$scope.$watch('data.czrm_categoria', function (val) {
		if (!editStatus) {
			$scope.data.czrm_sottocategoria1 = '';
		}
		var srvVal = $scope.data.czrm_servizio;
		var s1vals = val ? _getS1Children(srvVal, val) : [];
		$scope.czrmS1Options = s1vals.length
			? $scope.czrmAllS1Options.filter(function (o) { return s1vals.indexOf(o.value) !== -1; })
			: [];
	});
	$scope.serviceContractFieldPresent = false;
	$scope.structure = null;
	var availableModules = getLocalModules();
	if (availableModules[ 'ServiceContracts' ] !== undefined) {
		$scope.serviceContractFieldPresent = true;
	}
	if ($translatePartialLoader !== undefined) {
		$translatePartialLoader.addPart('home');
		$translatePartialLoader.addPart('HelpDesk');
	}

	function splitFields(arr, size) {
		var newArr = [];
		for (var i = 0; i < arr.length; i += size) {
			newArr.push(arr.slice(i, i + size));
		}
		return newArr;
	}
	$scope.openDatePicker = function ($event, elementOpened) {
		$event.preventDefault();
		$event.stopPropagation();
		$scope.datemodel[ elementOpened ] = !$scope.datemodel[ elementOpened ];
	};

	$scope.openTimePicker = function ($event, elementOpened) {
		$event.preventDefault();
		$event.stopPropagation();
		$scope.timemodel[ elementOpened ] = !$scope.timemodel[ elementOpened ];
	};
	// Disable weekend selection
	$scope.disabled = function (date, mode) {
		return (mode === 'day' && (date.getDay() === 0 || date.getDay() === 6));
	};

	$scope.minDate = new Date();

	if (!editStatus) {
		api.get(module + '/DescribeModule', {
			language: language
		})
				.success(function (structure) {
					var editables = [];
					var editablesText = [];
					$scope.timeLabels = [];
					$scope.multipicklistFields = [];
					$scope.referenceFields = [];
					$scope.nonAvailableReferenceFields = [];
					$scope.descriptionEnabled = false;
					$scope.disabledFields = [];
					if (structure.describe === undefined && structure.message === 'Contacts module is disabled') {
						alert("Contacts module has been disabled.");
						localStorage.clear();
						window.location.href = "index.php?module=Portal&view=Logout";
					}
					var describeFields = structure.describe ? structure.describe.fields : {};
					var describeFieldsArray = [];
					angular.forEach(describeFields, function(field) {
						describeFieldsArray.push(field);
					});
					angular.forEach(describeFieldsArray, function (field) {
						//If not editable push the field to disabledFields
						if (!field.editable) {
							$scope.disabledFields[ field.name ] = true;
						}
						if (field.name === 'ticketpriorities' && !field.editable) {
							$scope.ticketprioritiesNotPresent = true;
							if (field.default !== '') {
								$scope.defaultPriority = field.default;
							} else {
								$scope.defaultPriority = 'Normal';
							}
						}
						if (field.name === 'ticketstatus' && !field.editable) {
							$scope.ticketstatusNotPresent = true;
							if (field.default !== '') {
								$scope.defaultStatus = field.default;
							} else {
								$scope.defaultStatus = 'In Progress';
							}
						}
						if (field.name !== 'contact_id' && field.name !== 'parent_id' && field.name !== 'assigned_user_id' && field.name !== 'related_to' && field.name !== 'ticketseverities' && field.editable && field.type.name !== "text") {
							//If not editable push the field to disabledFields
							if (!field.editable) {
								$scope.disabledFields[ field.name ] = true;
							}
							if (field.type.name == 'string' && field.editable) {
								$scope.data[ field.name ] = field.default;
								if (field.name == 'ticket_title') {
									$scope.ticketTitleLabel = field.label;
									$scope.data[ 'ticket_title' ] = field.default;
								}
							}

							if (field.type.name == 'integer' && field.editable) {

								$scope.data[ field.name ] = field.default;

							}

							if (field.type.name == 'phone' || field.type.name == 'skype' && field.editable) {
								$scope.data[ field.name ] = field.default;
							}

							if (field.type.name == 'boolean' && field.editable) {
								if (field.default == "on") {
									$scope.data[ field.name ] = true;
								} else {
									$scope.data[ field.name ] = false;
								}
							}

							if (field.type.name == 'email' && field.editable) {
								$scope.data[ field.name ] = field.default;
							}

							if (field.type.name == 'url' && field.editable) {
								$scope.data[ field.name ] = field.default;
							}

							if (field.type.name == 'double' && field.editable) {
								$scope.data[ field.name ] = field.default;
							}

							if (field.type.name == 'currency' && field.editable) {
								$scope.data[ field.name ] = field.default;
							}

							if (field.type.name == 'time' && field.editable) {
								var date = new Date();
								$scope.timeField = true;
								$scope.timeLabels.push(field.name);
								if (field.default !== '') {
									var defaultTime = field.default.split(':');
									date.setHours(defaultTime[ 0 ]);
									date.setMinutes(defaultTime[ 1 ]);
									$scope.data[ field.name ] = date;
								} else {
									$scope.data[ field.name ] = date;
								}
							}
							if (field.type.name == 'date' && field.editable) {
								if (!isNaN(field.default)) {
									var date = new Date();
									$scope.data[ field.name ] = $filter('date')(date, "yyyy-MM-dd");
									$scope.minDate = $filter('date')(date, "yyyy-MM-dd");
								} else {
									$scope.data[ field.name ] = $filter('date')(field.default, "yyyy-MM-dd");
									$scope.minDate = $filter('date')(field.default, "yyyy-MM-dd");
								}
							}

							if (field.type.name == 'multipicklist' && field.editable) {
								$scope.multipicklistFields.push(field.name);
								var defaultValues = [];
								if (field.default !== null) {
									defaultValues = field.default.split(' |##| ');
								}
								var selectedValues = [];
								if (defaultValues.length !== 0) {
									angular.forEach(defaultValues, function (values, i) {
										var o = {};
										o.label = defaultValues[ i ];
										o.value = defaultValues[ i ];
										selectedValues.push(o);
									});
								}
								$scope.data[ field.name ] = selectedValues;
							}

							if (field.type.name == 'picklist' && field.editable) {
								var continueLoop = true;
								var defaultValue = field.default;
								angular.forEach(field.type.picklistValues, function (pickList, i) {
									if (continueLoop) {
										if (defaultValue !== '' && pickList.value == defaultValue) {
											field.value = field.type.picklistValues[ i ];
											field.index = i;
											continueLoop = false;
										} else if (defaultValue === '') {
											field.value = field.type.picklistValues[ i ];
											field.defaultIndex = i;
											continueLoop = false;
										}
									}
								});
								if (field.type.picklistValues && field.type.picklistValues.length > 0) {
									if (field.index === undefined) {
										$scope.data[ field.name ] = field.type.picklistValues[ 0 ].value;
									} else {
										$scope.data[ field.name ] = field.type.picklistValues[ field.index ].value;
									}
								}
							}
							if (field.name !== 'ticket_title') {
								editables.push(field)
							}
						}
						if (field.type.name === "text" && field.editable) {
							$scope.data[ field.name ] = field.default;
							editablesText.push(field);
						}
					});
					var newEditables = [];
					angular.forEach(editables, function (field, i) {
						var isDeleted = false;
						if (field.type.name === "reference") {
							if (field.type.refersTo[ 0 ] === undefined || availableModules[ field.type.refersTo[ 0 ] ] === undefined) {
								isDeleted = true;
							}
						}
						if (!isDeleted) {
							if (field.type.name === "reference") {
								$scope.referenceFields.push(field.name);
							}
							newEditables.push(field);
						}
					});
					editables = newEditables;
					$scope.fields = splitFields(editables, 2);
					angular.forEach(editables, function (f) {
						if (f.name === 'czrm_servizio')        { $scope.czrmServizioOptions     = f.type.picklistValues || []; }
						if (f.name === 'czrm_categoria')       { $scope.czrmAllCategoriaOptions = f.type.picklistValues || []; }
						if (f.name === 'czrm_sottocategoria1') { $scope.czrmAllS1Options        = f.type.picklistValues || []; }
					});
					if (editablesText.length !== 0) {
						$scope.textFieldsEnabled = true;
						$scope.editableText = editablesText;
					}
				});

	}

	$scope.fetchReferenceRecords = function (module, query) {
		var records = [];
		return $http.get('index.php?module=' + module + '&api=FetchReferenceRecords', {
			params: {
				module: module,
				query: query
			}
		})
				.then(function (response) {
					angular.forEach(response.data.result, function (record, i) {
						if (angular.isObject(record)) {
							records.push(response.data.result[ i ]);
						}
					})
					return records;
				});
	}

	$scope.save = function (validity, dateFilter) {
		if (!validity) {
			$scope.submit = true;
			return false;
		}
		if ($scope.data['ticketcategories'] === 'Appuntamento' && !editStatus && !$scope.data['agenda_slot_id']) {
			$scope.atcSlotRequired = true;
			return false;
		}
		$scope.atcSlotRequired = false;

		if ($scope.referenceFields.length > 0) {
			angular.forEach($scope.referenceFields, function (label) {
				if ($scope.data[ label ] !== undefined && $scope.data[ label ] !== '') {
					$scope.data[ label ] = $scope.data[ label ].id;
				} else {
					$scope.data[ label ] = '';
				}
			});
		}

		if ($scope.multipicklistFields.length !== 0) {
			angular.forEach($scope.multipicklistFields, function (label) {
				var choosenValues = $scope.data[ label ];
				var transformedValues = [];
				angular.forEach(choosenValues, function (values, i) {
					if (values.value !== '')
						transformedValues.push(values.value)
				});
				$scope.data[ label ] = '';
				if (transformedValues.length > 0) {
					$scope.data[ label ] = transformedValues;
				}
			});
		}

		if ($scope.timeField) {
			angular.forEach($scope.timeLabels, function (label) {
				var convertedTime = $filter('date')($scope.data[ label ], "HH:mm A");
				$scope.data[ label ] = convertedTime;
			})
		}
		// Filtering non-editable fields from POST data.
		angular.forEach($scope.data, function (data, i) {

			if ($scope.disabledFields[ i ]) {
				delete($scope.data[ i ]);
			}
		});
		if ($scope.data[ 'serviceid' ] !== undefined) {
			$scope.data[ 'serviceid' ] = $scope.data[ 'serviceid' ].id;
		}
		if ($scope.ticketprioritiesNotPresent || $scope.data[ 'ticketpriorities' ] === '') {
			$scope.data[ 'ticketpriorities' ] = $scope.defaultPriority;
		}
		if ($scope.ticketstatusNotPresent || $scope.data[ 'ticketstatus' ] === '') {
			$scope.data[ 'ticketstatus' ] = $scope.defaultStatus;
		}
		var params = {
			record: $scope.data
		}

		if (editStatus)
			params.recordId = $scope.editRecord.id;
		$modalInstance.close($scope.data);
		api.post(module + '/SaveRecord', params)
				.success(function (savedRecord) {
					$modalInstance.dismiss('cancel');
					if (savedRecord.record !== undefined) {
						var ticketId = savedRecord.record.id;
						if (!editStatus && $scope.editRecord.attachedFile && $scope.editRecord.attachedFile.length > 0) {
							var fd = new FormData();
							fd.append('module', 'Documents');
							fd.append('api', 'UploadAttachment');
							fd.append('parentId', ticketId);
							fd.append('file', $scope.editRecord.attachedFile[0]);
							$http.post('index.php?', fd, {
								transformRequest: angular.identity,
								headers: { 'Content-Type': undefined }
							}).then(function () {
								window.location.href = 'index.php?module=HelpDesk&view=Detail&id=' + ticketId;
							}, function () {
								window.location.href = 'index.php?module=HelpDesk&view=Detail&id=' + ticketId;
							});
						} else {
							window.location.href = 'index.php?module=HelpDesk&view=Detail&id=' + ticketId;
						}
					}
					if (savedRecord.record === undefined) {
						alert(savedRecord.message);
					}
				});
	}

	// â”€â”€ ATCAgenda: Prenotazione Appuntamento â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€

	$scope.atc = {
		resources: [], loadingResources: false,
		selectedResourceId: null, selectedServiceName: '',
		loadingSlots: false, slotsLoaded: false,
		days: [], selectedDay: null, selectedDaySlots: [],
		selectedSlotId: null, selectedDateLabel: '', selectedTimeFrom: ''
	};
	$scope.atcSlotRequired = false;

	$scope.atcLoadResources = function() {
		AppointmentService.loadResources($scope, 'PA_APPOINTMENT', null);
	};

	$scope.atcOnServiceChange = function(resourceId) {
		angular.extend($scope.atc, {
			slotsLoaded: false, days: [], selectedDay: null, selectedDaySlots: [], selectedSlotId: null
		});
		$scope.data['agenda_slot_id']     = '';
		$scope.data['agenda_resource_id'] = '';
		if (!resourceId) return;
		angular.forEach($scope.atc.resources, function(r) {
			if (String(r.id) === String(resourceId)) { $scope.atc.selectedServiceName = r.name; }
		});
		$scope.atcLoadSlots(resourceId);
	};

	$scope.atcLoadSlots = function(resourceId) {
		AppointmentService.loadSlots($scope, resourceId);
	};

	$scope.atcSelectDay = function(day) {
		$scope.atc.selectedDay      = day.date;
		$scope.atc.selectedDaySlots = day.slots;
		$scope.atc.selectedSlotId   = null;
		$scope.data['agenda_slot_id'] = '';
	};

	$scope.atcSelectSlot = function(slot) {
		$scope.atc.selectedSlotId         = slot.id;
		$scope.data['agenda_slot_id']     = slot.id;
		$scope.data['agenda_resource_id'] = $scope.atc.selectedResourceId;

		var d    = new Date(slot.slot_start.substring(0, 10) + 'T00:00:00');
		var disp = ('0'+d.getDate()).slice(-2) + '/' + ('0'+(d.getMonth()+1)).slice(-2) + '/' + d.getFullYear();
		$scope.atc.selectedDateLabel = disp;
		$scope.atc.selectedTimeFrom  = slot.timeFrom;

		$scope.data['ticket_title'] = 'Appuntamento ' + $scope.atc.selectedServiceName + ' - ' + disp + ' ' + slot.timeFrom;
		$scope.data['description']  = 'Appuntamento prenotato\nServizio: ' + $scope.atc.selectedServiceName +
		                              '\nData: ' + disp + '\nOra: ' + slot.timeFrom;
		$scope.atcSlotRequired = false;
	};

	$scope.atcClearSlot = function() {
		angular.extend($scope.atc, { selectedSlotId: null, selectedDay: null, selectedDaySlots: [] });
		$scope.data['agenda_slot_id']     = '';
		$scope.data['agenda_resource_id'] = '';
	};

	$scope.$watch(function() { return $scope.data['ticketcategories']; }, function(nv) {
		if (nv === 'Appuntamento' && !editStatus) {
			if (!$scope.atc.resources.length && !$scope.atc.loadingResources) {
				$scope.atcLoadResources();
			}
		} else if (!editStatus) {
			angular.extend($scope.atc, {
				selectedResourceId: null, selectedSlotId: null,
				selectedDay: null, days: [], slotsLoaded: false
			});
			$scope.data['agenda_slot_id']     = '';
			$scope.data['agenda_resource_id'] = '';
		}
	});

	$scope.cancel = function () {
		$modalInstance.dismiss('cancel');
	}

	if (editStatus) {
		$scope.newcomment = {};
		$scope.commentAdded = false;
		$scope.documentAttached = false;

		$scope.addComment = function(validity) {
			if (!validity) { $scope.commentValidate = true; return; }
			$scope.commentValidate = false;
			$scope.savingComment = true;
			api.post('ModComments/AddComment', {
				comment: {
					related_to: $scope.editRecord.id,
					commentcontent: $scope.newcomment.commentcontent
				}
			}).success(function() {
				$scope.savingComment = false;
				$scope.commentAdded = true;
				$scope.newcomment = {};
				$timeout(function() { $scope.commentAdded = false; }, 3000);
			});
		};

		$scope.saveAttachment = function() {
			if (!$scope.editRecord.attachedFile || !$scope.editRecord.attachedFile.length) return;
			var fd = new FormData();
			fd.append('module', 'Documents');
			fd.append('api', 'UploadAttachment');
			fd.append('parentId', $scope.editRecord.id);
			fd.append('file', $scope.editRecord.attachedFile[0]);
			$http.post('index.php?', fd, {
				transformRequest: angular.identity,
				headers: {'Content-Type': undefined}
			}).then(function() {
				$scope.documentAttached = true;
				$scope.editRecord.attachedFile = null;
				$timeout(function() { $scope.documentAttached = false; }, 3000);
			}, function() {
				$scope.uploadError = true;
				$timeout(function() { $scope.uploadError = false; }, 4000);
			});
		};

		var editFields = [];
		var editableTextFields = [];
		$scope.referenceFields = [];
		$scope.nonAvailableReferenceFields = [];
		$scope.multipicklistFields = [];
		$scope.timeLabels = [];
		$scope.header = record.identifierName.label;
		$scope.modalTitle = record[ $scope.header ]
		$scope.disabledFields = [];
		api.get(module + '/DescribeModule')
				.success(function (describe) {
					var editableFields = describe.describe ? describe.describe.fields : [];
					$scope.data[ 'ticket_title' ] = record[ record.identifierName.label ];
					angular.forEach(editableFields, function (field) {
						//If not editable push the field to disabledFields
						if (!field.editable) {
							$scope.disabledFields[ field.name ] = true;
						}
						if (field.name !== 'contact_id' && field.name !== 'parent_id' && field.name !== 'assigned_user_id' && field.name !== 'related_to' && field.name !== 'ticketseverities' && field.type.name !== 'text' && field.editable) {
							if (field.type.name == 'string') {
								if (field.name == 'ticket_title') {
									$scope.ticketTitleLabel = field.label;
								}
								if (record[ field.label ] === '') {
									$scope.data[ field.name ] = field.default;
								} else {
									$scope.data[ field.name ] = record[ field.label ];
								}
							}

							if (field.type.name == 'integer') {
								if (record[ field.label ] === '') {
									$scope.data[ field.name ] = field.default;
								} else {
									$scope.data[ field.name ] = record[ field.label ];
								}
							}

							if (field.type.name == 'phone' || field.type.name == 'skype') {
								if (record[ field.label ] === '') {
									$scope.data[ field.name ] = field.default;
								} else {
									$scope.data[ field.name ] = record[ field.label ];
								}
							}

							if (field.type.name == 'boolean') {
								if (record[ field.label ] === '') {
									$scope.data[ field.name ] = false;
								}
								if (record[ field.label ] == "Yes" || field.default == "on") {
									$scope.data[ field.name ] = true;
								} else {
									$scope.data[ field.name ] = false;
								}
							}

							if (field.type.name == 'email') {
								if (record[ field.label ] === '') {
									$scope.data[ field.name ] = field.default;
								} else {
									$scope.data[ field.name ] = record[ field.label ];
								}
							}

							if (field.type.name == 'url') {
								if (record[ field.label ] === '') {
									$scope.data[ field.name ] = field.default;
								} else {
									$scope.data[ field.name ] = record[ field.label ];
								}
							}

							if (field.type.name == 'reference') {
								if (record[ field.label ] === '' || record[ field.label ] === 0) {
									$scope.data[ field.name ] = '';
								} else {
									$scope.data[ field.name ] = record.referenceFields[ field.label ];
								}
							}

							if (field.type.name == 'double') {
								if (record[ field.label ] === '') {
									$scope.data[ field.name ] = field.default;
								} else {
									$scope.data[ field.name ] = record[ field.label ];
								}
							}

							if (field.type.name == 'currency') {
								if (record[ field.label ] === '') {
									$scope.data[ field.name ] = field.default;
								} else {
									$scope.data[ field.name ] = record[ field.label ];
								}
							}

							if (field.type.name == 'picklist') {
								var continueLoop = true;
								var defaultValue = field.default;
								angular.forEach(field.type.picklistValues, function (pickList, i) {
									if (continueLoop) {
										if (pickList.label == record[ field.label ] && record[ field.label ] !== '') {
											field.value = field.type.picklistValues[ i ];
											field.index = i;
											continueLoop = false;
										} else if (record[ field.label ] == '' && pickList.value == defaultValue) {
											field.value = field.type.picklistValues[ i ];
											field.index = i;
											continueLoop = false;
										}
									}
								});
								if (field.type.picklistValues && field.type.picklistValues.length > 0) {
									if (field.index === undefined) {
										$scope.data[ field.name ] = field.type.picklistValues[ 0 ].value;
									} else {
										$scope.data[ field.name ] = field.type.picklistValues[ field.index ].value;
									}
								}
							}

							if (field.type.name == 'multipicklist') {
								$scope.multipicklistFields.push(field.name);
								var defaultValues = [];
								var recordValues = record[ field.label ].split(',');
								if (field.default !== null) {
									defaultValues = field.default.split(' |##| ');
								}
								var selectedValues = [];
								if (recordValues.length > 0 && recordValues[ 0 ] !== '') {
									angular.forEach(recordValues, function (values, i) {
										var o = {};
										o.label = values;
										o.value = values;
										selectedValues.push(o);
									});
								} else if ((recordValues.length > 0 || recordValues[ 0 ] !== '') && defaultValues.length > 0) {
									angular.forEach(defaultValues, function (values, i) {
										var o = {};
										o.label = values;
										o.value = values;
										selectedValues.push(o);
									});
								}
								$scope.data[ field.name ] = selectedValues;
							}

							if (field.type.name == 'date') {
								if (record[ field.label ] === '' && !isNaN(field.default)) {
									var date = new Date();
									$scope.data[ field.name ] = $filter('date')(date, "yyyy-MM-dd");
									$scope.minDate = $filter('date')(record[ field.label ], "yyyy-MM-dd");
								} else if (record[ field.label ] === '' && isNaN(field.default)) {
									$scope.data[ field.name ] = $filter('date')(field.default, "yyyy-MM-dd");
									$scope.minDate = $filter('date')(field.default, "yyyy-MM-dd");
								} else {
									$scope.data[ field.name ] = $filter('date')(record[ field.label ], "yyyy-MM-dd");
									$scope.minDate = $filter('date')(record[ field.label ], "yyyy-MM-dd");
								}
							}

							if (field.type.name == 'time') {
								var date = new Date();
								$scope.timeField = true;
								$scope.timeLabels.push(field.name);
								if (record[ field.label ] !== '') {
									var selectedTime = record[ field.label ].split(':');
									date.setHours(selectedTime[ 0 ]);
									date.setMinutes(selectedTime[ 1 ]);
									$scope.data[ field.name ] = date;
								} else if (field.default !== '') {
									var defaultTime = field.default.split(':');
									date.setHours(defaultTime[ 0 ]);
									date.setMinutes(defaultTime[ 1 ]);
									$scope.data[ field.name ] = date;
								} else {
									$scope.data[ field.name ] = date;
								}
							}
							if (field.name !== 'ticket_title') {
								editFields.push(field)
							}
						}
						if (field.type.name === "text" && field.editable) {
							editableTextFields.push(field);
							if (record[ field.label ] !== '') {
								$scope.data[ field.name ] = record[ field.label ];
							} else {
								$scope.data[ field.name ] = field.default;
							}
						}
					});

					var newEditFields = [];
					angular.forEach(editFields, function (field, i) {
						var isDeleted = false;
						if (field.type.name === "reference") {
							if (field.type.refersTo[ 0 ] === undefined || availableModules[ field.type.refersTo[ 0 ] ] === undefined) {
								isDeleted = true;
							}
						}
						if (!isDeleted) {
							if (field.type.name === "reference") {
								$scope.referenceFields.push(field.name);
							}
							newEditFields.push(field);
						}
						if (field.type.name === 'reference' && availableModules[ field.type.refersTo[ 0 ] ] === undefined) {
							$scope.nonAvailableReferenceFields.push(field.name);
						}
					});
					editFields = newEditFields;
					$scope.fields = splitFields(editFields, 2);
					if (editableTextFields.length !== 0) {
						$scope.textFieldsEnabled = true;
						$scope.editableText = editableTextFields;
					}
				})
	}
}

function HelpDesk_AptmModal_Component($scope, $modalInstance, ticketId, aptmHttp, AppointmentService) {

	$scope.mode    = 'loading'; // loading | view | reschedule | confirm_cancel | saving | error
	$scope.booking = null;
	$scope.error   = null;

	$scope.atc = {
		resources: [], loadingResources: false,
		selectedResourceId: null, selectedServiceName: '',
		loadingSlots: false, slotsLoaded: false,
		days: [], selectedDay: null, selectedDaySlots: [],
		selectedSlotId: null, selectedDateLabel: '', selectedTimeFrom: '', selectedTimeTo: ''
	};

	// --- Caricamento prenotazione corrente ---
	function loadBooking() {
		$scope.mode = 'loading';
		aptmHttp.get('index.php', { params: { module: 'ATCAgenda', api: 'GetBooking', ticket_id: ticketId } })
			.success(function (data) {
				if (data.success && data.result && data.result.booking_id) {
					$scope.booking = data.result;
					$scope.mode = 'view';
				} else {
					$scope.mode  = 'error';
					$scope.error = 'Nessuna prenotazione trovata per questo ticket.';
				}
			})
			.error(function () {
				$scope.mode  = 'error';
				$scope.error = 'Errore durante il caricamento della prenotazione.';
			});
	}
	loadBooking();

	// --- Helpers data ---
	// --- Caricamento servizi ---
	$scope.atcLoadResources = function () {
		AppointmentService.loadResources($scope, 'PA_APPOINTMENT', function() {
			if ($scope.booking && $scope.booking.resource_id) {
				$scope.atc.selectedResourceId = $scope.booking.resource_id;
				$scope.atcOnServiceChange($scope.booking.resource_id);
			}
		});
	};

	$scope.atcOnServiceChange = function (resourceId) {
		angular.extend($scope.atc, {
			slotsLoaded: false, days: [], selectedDay: null, selectedDaySlots: [],
			selectedSlotId: null, selectedDateLabel: '', selectedTimeFrom: '', selectedTimeTo: ''
		});
		if (!resourceId) return;
		angular.forEach($scope.atc.resources, function (r) {
			if (r.id === resourceId) $scope.atc.selectedServiceName = r.name;
		});
		$scope.atcLoadSlots(resourceId);
	};

	$scope.atcLoadSlots = function (resourceId) {
		AppointmentService.loadSlots($scope, resourceId);
	};

	$scope.atcSelectDay = function (day) {
		$scope.atc.selectedDay      = day.date;
		$scope.atc.selectedDaySlots = day.slots;
		$scope.atc.selectedSlotId   = null;
	};

	$scope.atcSelectSlot = function (slot) {
		$scope.atc.selectedSlotId = slot.id;
		var wds = ['dom', 'lun', 'mar', 'mer', 'gio', 'ven', 'sab'];
		var mos = ['gen', 'feb', 'mar', 'apr', 'mag', 'giu', 'lug', 'ago', 'set', 'ott', 'nov', 'dic'];
		var d   = new Date(slot.slot_start.substring(0, 10) + 'T00:00:00');
		$scope.atc.selectedDateLabel = wds[d.getDay()] + ' ' + d.getDate() + ' ' + mos[d.getMonth()];
		$scope.atc.selectedTimeFrom  = slot.timeFrom;
		$scope.atc.selectedTimeTo    = slot.timeTo;
	};

	// --- Modifica appuntamento ---
	$scope.startReschedule = function () {
		$scope.mode = 'reschedule';
		if (!$scope.atc.resources.length && !$scope.atc.loadingResources) {
			$scope.atcLoadResources();
		}
	};

	$scope.saveMove = function () {
		if (!$scope.atc.selectedSlotId) return;
		$scope.mode = 'saving';
		var newTitle = 'Appuntamento ' + $scope.atc.selectedServiceName + ' - ' +
		               $scope.atc.selectedDateLabel + ' ' + $scope.atc.selectedTimeFrom;
		aptmHttp.post('index.php?module=ATCAgenda&api=MoveBooking', {
			booking_id:  $scope.booking.booking_id,
			new_slot_id: $scope.atc.selectedSlotId,
			ticket_id:   ticketId,
			new_title:   newTitle
		}).success(function (data) {
			if (data.success && data.result && data.result.success) {
				$modalInstance.close({ action: 'moved', newTitle: newTitle });
			} else {
				$scope.mode  = 'error';
				$scope.error = (data.result && data.result.error) ? data.result.error : 'Errore durante la modifica dell\'appuntamento.';
			}
		}).error(function () {
			$scope.mode  = 'error';
			$scope.error = 'Errore di rete durante la modifica.';
		});
	};

	// --- Annulla appuntamento ---
	$scope.startCancel = function () {
		$scope.mode = 'confirm_cancel';
	};

	$scope.confirmCancel = function () {
		$scope.mode = 'saving';
		aptmHttp.post('index.php?module=ATCAgenda&api=CancelBooking', {
			booking_id: $scope.booking.booking_id,
			ticket_id:  ticketId
		}).success(function (data) {
			if (data.success && data.result && data.result.success) {
				$modalInstance.close({ action: 'cancelled' });
			} else {
				$scope.mode  = 'error';
				$scope.error = (data.result && data.result.error) ? data.result.error : 'Errore durante la cancellazione.';
			}
		}).error(function () {
			$scope.mode  = 'error';
			$scope.error = 'Errore di rete durante la cancellazione.';
		});
	};

	$scope.cancel = function () {
		$modalInstance.dismiss('cancel');
	};
}

// â”€â”€ BookAppointment wizard (standalone page controller) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
function HelpDesk_BookAppointment_Component($scope, $http, $rootScope, $api) {

	$scope.currentStep     = 1;
	$scope.submitting      = false;
	$scope.submitted       = false;
	$scope.submitError     = null;
	$scope.createdTicketId = null;

	$scope.form = { motivo: '', dettagli: '' };
	$scope.formErrors = {};

	$scope.location = null;
	var unwatchConfig = $rootScope.$watch('portalConfig', function(cfg) {
		if (cfg && cfg.location) {
			$scope.location = cfg.location;
			unwatchConfig();
		}
	}, true);

	$scope.atc = {
		resources: [], loadingResources: true, selectedResource: null,
		loadingSlots: false, slotsLoaded: false,
		days: [], selectedDay: null, selectedDaySlots: [],
		selectedSlotId: null,
		selectedResourceName: '',
		selectedDateLabel: '', selectedTimeFrom: '', selectedTimeTo: '',
		slotRequired: false
	};

	// Carica risorse all'avvio via $http (stessa chiamata usata dal modal EditView)
	$http.get('index.php', { params: { module: 'ATCAgenda', api: 'GetResources', agenda_type_code: 'PA_APPOINTMENT' }, skipInterceptor: true })
		.success(function(data) {
			$scope.atc.loadingResources = false;
			if (data.success && data.result) {
				$scope.atc.resources = data.result;
			}
		})
		.error(function() {
			$scope.atc.loadingResources = false;
		});

	function fmtDate(d) {
		return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2);
	}

	function dayLabel(dateStr) {
		var d   = new Date(dateStr + 'T00:00:00');
		var wds = ['dom', 'lun', 'mar', 'mer', 'gio', 'ven', 'sab'];
		var mos = ['gen', 'feb', 'mar', 'apr', 'mag', 'giu', 'lug', 'ago', 'set', 'ott', 'nov', 'dic'];
		return { weekday: wds[d.getDay()], dayNum: d.getDate(), month: mos[d.getMonth()] };
	}

	function loadSlots() {
		var today  = new Date();
		var dateTo = new Date(today.getTime() + 30 * 24 * 3600 * 1000);
		$scope.atc.loadingSlots = true;
		$scope.atc.slotsLoaded  = false;
		$http.get('index.php', {
			params: {
				module: 'ATCAgenda', api: 'GetSlots',
				resource_id: $scope.atc.selectedResource,
				date_from: fmtDate(today), date_to: fmtDate(dateTo)
			},
			skipInterceptor: true
		}).then(function(res) {
			$scope.atc.loadingSlots = false;
			if (res.data && res.data.success) {
				var map = {};
				angular.forEach(res.data.result, function(s) {
					var dk = s.slot_start.substring(0, 10);
					if (!map[dk]) {
						var l = dayLabel(dk);
						map[dk] = { date: dk, weekday: l.weekday, dayNum: l.dayNum, month: l.month, slots: [] };
					}
					s.timeFrom = s.slot_start.substring(11, 16);
					s.timeTo   = s.slot_end.substring(11, 16);
					map[dk].slots.push(s);
				});
				$scope.atc.days      = Object.keys(map).sort().map(function(k) { return map[k]; });
				$scope.atc.slotsLoaded = true;
			}
		}, function() {
			$scope.atc.loadingSlots = false;
		});
	}

	$scope.onResourceChange = function() {
		$scope.atc.slotsLoaded      = false;
		$scope.atc.days             = [];
		$scope.atc.selectedDay      = null;
		$scope.atc.selectedDaySlots = [];
		$scope.atc.selectedSlotId   = null;
		if (!$scope.atc.selectedResource) return;
		angular.forEach($scope.atc.resources, function(r) {
			if (String(r.id) === String($scope.atc.selectedResource)) {
				$scope.atc.selectedResourceName = r.name;
			}
		});
	};

	$scope.selectDay = function(day) {
		$scope.atc.selectedDay      = day.date;
		$scope.atc.selectedDaySlots = day.slots;
		$scope.atc.selectedSlotId   = null;
	};

	$scope.selectSlot = function(slot) {
		$scope.atc.selectedSlotId = slot.id;
		var d = new Date(slot.slot_start.substring(0, 10) + 'T00:00:00');
		$scope.atc.selectedDateLabel = ('0' + d.getDate()).slice(-2) + '/' + ('0' + (d.getMonth() + 1)).slice(-2) + '/' + d.getFullYear();
		$scope.atc.selectedTimeFrom  = slot.timeFrom;
		$scope.atc.selectedTimeTo    = slot.timeTo;
	};

	$scope.goToStep2 = function() {
		$scope.formErrors = {};
		if (!$scope.atc.selectedResource) { $scope.formErrors.resourceId = true; return; }
		if (!$scope.form.motivo || !$scope.form.motivo.trim()) { $scope.formErrors.motivo = true; return; }
		$scope.currentStep++;
		if (!$scope.atc.slotsLoaded && !$scope.atc.loadingSlots) { loadSlots(); }
	};

	$scope.goToStep3 = function() {
		if (!$scope.atc.selectedSlotId) { $scope.atc.slotRequired = true; return; }
		$scope.atc.slotRequired = false;
		$scope.currentStep++;
	};

	$scope.goBack = function(targetStep) {
		$scope.submitError = null;
		$scope.currentStep = targetStep;
	};

	$scope.confirm = function() {
		$scope.submitting  = true;
		$scope.submitError = null;

		var title = 'Appuntamento ' + $scope.atc.selectedResourceName +
		            ' - ' + $scope.atc.selectedDateLabel + ' ' + $scope.atc.selectedTimeFrom;
		var desc  = 'Appuntamento prenotato\n' +
		            'Servizio: ' + $scope.atc.selectedResourceName + '\n' +
		            'Data: '     + $scope.atc.selectedDateLabel     + '\n' +
		            'Ora: '      + $scope.atc.selectedTimeFrom + '-' + $scope.atc.selectedTimeTo + '\n' +
		            'Motivo: '   + $scope.form.motivo +
		            ($scope.form.dettagli ? '\nDettagli: ' + $scope.form.dettagli : '');

		$api.post('HelpDesk/SaveRecord', {
			record: {
				ticket_title:        title,
				description:         desc,
				ticketcategories:    'Appuntamento',
				czrm_servizio:       'Richiesta Appuntamento',
				czrm_categoria:      'Appuntamento',
				czrm_sottocategoria1: 'Appuntamento',
				agenda_slot_id:      $scope.atc.selectedSlotId,
				agenda_resource_id:  $scope.atc.selectedResource
			}
		}).success(function(savedRecord) {
			$scope.submitting = false;
			if (savedRecord && savedRecord.record) {
				$scope.createdTicketId = savedRecord.record.id;
				$scope.submitted = true;
			} else {
				$scope.submitError = (savedRecord && savedRecord.message) ? savedRecord.message : 'Errore durante il salvataggio.';
			}
		}).error(function() {
			$scope.submitting  = false;
			$scope.submitError = 'Errore di rete. Riprova.';
		});
	};

	$scope.goToTicket = function() {
		if ($scope.createdTicketId) {
			window.location.href = 'index.php?module=HelpDesk&view=Detail&id=' + $scope.createdTicketId;
		}
	};
}

/* â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
 * HelpDesk_Services_Component
 * Catalogo servizi online (Services.tpl)
 * â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
function HelpDesk_Services_Component($scope, $http) {
	$scope.loading      = true;
	$scope.categories   = [];
	$scope.flatServices = [];

	function buildFlatList() {
		$scope.flatServices = [];
		angular.forEach($scope.categories, function(cat) {
			angular.forEach(cat.services, function(s, idx) {
				s._category = (idx === 0) ? cat.name : null;
				if (s.icon && s.icon.indexOf('ti-') !== 0) { s.icon = 'ti-' + s.icon; }
				$scope.flatServices.push(s);
			});
		});
		$scope.flatServices.push({
			id:          '_appointment',
			_category:   null,
			icon:        'ti-calendar-event',
			title:       'Prenota Appuntamento',
			description: 'Prenota un appuntamento presso gli uffici comunali',
			_href:       'index.php?module=HelpDesk&view=BookAppointment'
		});
	}

	$http.get('index.php', {
		params: { module: 'HelpDesk', api: 'GetServiceConfig', id: 'all' }
	}).success(function(data) {
		$scope.loading = false;
		var services = (data && data.result) ? data.result : [];

		var catMap = {}, catOrder = [];
		angular.forEach(services, function(svc) {
			var cat = svc.category || 'Altro';
			if (!catMap[cat]) { catMap[cat] = []; catOrder.push(cat); }
			catMap[cat].push(svc);
		});

		var cats = [];
		angular.forEach(catOrder, function(c) {
			cats.push({ name: c, services: catMap[c] });
		});
		$scope.categories = cats;
		buildFlatList();
	}).error(function() {
		$scope.loading = false;
	});
}

/* â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
 * HelpDesk_ServiceWizard_Component
 * Wizard generico guidato dalla configurazione JSON (ServiceWizard.tpl)
 * â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€ */
function HelpDesk_ServiceWizard_Component($scope, $http, $api, $q, $rootScope) {
	$scope.loading     = true;
	$scope.loadError   = null;
	$scope.service     = null;
	$scope.phase       = 'wizard'; // wizard | summary | payment | success
	$scope.currentStep = 0;
	$scope.currentStepDef = {};
	$scope.formData    = {};
	$scope.formFiles   = {};
	$scope.formFileNames = {};
	$scope.errors      = {};
	$scope.submitting  = false;
	$scope.submitError = null;
	$scope.createdTicketId = null;

	// PagoPA state
	$scope.pagopa = {
		loading:      false,
		error:        null,
		iuv:          null,
		codiceAvviso: null,
		importo:      null,
		causale:      null,
		checkoutUrl:  null,
		demoMode:     true,
		pagato:       false,
		pagatoIl:     null
	};

	$scope.atc = {
		resources: [], loadingResources: false, selectedResource: null,
		loadingSlots: false, slotsLoaded: false,
		days: [], selectedDay: null, selectedDaySlots: [],
		selectedSlotId: null,
		selectedResourceName: '',
		selectedDateLabel: '', selectedTimeFrom: '', selectedTimeTo: '',
		slotRequired: false
	};

	// â”€â”€ Read serviceId from URL â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
	function getUrlParam(name) {
		var match = window.location.search.match(new RegExp('[?&]' + name + '=([^&]*)'));
		return match ? decodeURIComponent(match[1]) : null;
	}
	var serviceId = getUrlParam('serviceId');

	if (!serviceId) {
		$scope.loading   = false;
		$scope.loadError = 'Servizio non specificato.';
		return;
	}

	// â”€â”€ Load service config â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
	// SPID field mapping: SPID attribute → form field names for the richiedente.
	// Third-party fields (bambino_*, tecnico_*) are intentionally excluded.
	var SPID_FIELD_MAP = {
		'nome': 'nome', 'cognome': 'cognome', 'cf': 'cf',
		'email': 'email', 'telefono': 'telefono', 'data_nascita': 'data_nascita',
		// intestatario variants (certificato_anagrafico)
		'int_nome': 'nome', 'int_cognome': 'cognome', 'int_cf': 'cf', 'int_nascita': 'data_nascita',
		// genitore richiedente (mensa/asilo)
		'genitore_nome': 'nome', 'genitore_cognome': 'cognome',
		'genitore_email': 'email', 'genitore_telefono': 'telefono',
	};

	function prefillFromSpid(spidUser) {
		if (!spidUser || !$scope.service) return;
		angular.forEach($scope.service.steps, function(step) {
			angular.forEach(step.fields, function(field) {
				var spidKey = SPID_FIELD_MAP[field.name];
				if (spidKey && spidUser[spidKey] && !$scope.formData[field.name]) {
					$scope.formData[field.name] = spidUser[spidKey];
				}
			});
		});
	}

	$http.get('index.php', {
		params: { module: 'HelpDesk', api: 'GetServiceConfig', id: serviceId }
	}).success(function(data) {
		$scope.loading = false;
		var svc = data && data.result;
		if (!svc || !svc.id) {
			$scope.loadError = 'Servizio non trovato.';
			return;
		}
		$scope.service        = svc;
		$scope.currentStep    = 0;
		$scope.currentStepDef = svc.steps[0] || {};
		rebuildFieldVisibility();

		// SPID prefill: populate matching richiedente fields from session data.
		// $rootScope.spidUser caches the result across wizard navigations.
		if ($scope.$root.spidUser) {
			prefillFromSpid($scope.$root.spidUser);
		} else {
			$http.get('index.php', {
				params: { module: 'Portal', api: 'GetSpidUserData' }
			}).success(function(res) {
				var payload = res && res.result;
				if (payload && payload.is_spid && payload.user) {
					$scope.$root.spidUser = payload.user;
					prefillFromSpid(payload.user);
				}
			});
		}

		if ($scope.currentStepDef.type === 'appointment') {
			atcLoadResources($scope.currentStepDef.agenda_type_code);
		}
	}).error(function() {
		$scope.loading   = false;
		$scope.loadError = 'Errore durante il caricamento del servizio.';
	});

	// â”€â”€ Helpers â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
	$scope.progressPct = function() {
		if (!$scope.service) return 0;
		var total = $scope.service.steps.length;
		if ($scope.phase === 'summary') return 100;
		return Math.round(($scope.currentStep / total) * 100);
	};

	$scope.isFieldVisible = function(field) {
		if (!field || !field.show_if) return true;
		var si  = field.show_if;
		var val = $scope.formData[si.field];
		if (si.value !== undefined)     return val === si.value;
		if (si.value_not !== undefined) return val !== si.value_not;
		return true;
	};

	$scope.fieldVisible = {};
	function rebuildFieldVisibility() {
		var map = {};
		var fields = ($scope.currentStepDef && $scope.currentStepDef.fields) || [];
		fields.forEach(function(f) { map[f.name] = $scope.isFieldVisible(f); });
		$scope.fieldVisible = map;
	}
	$scope.$watchCollection('formData', rebuildFieldVisibility);
	$scope.$watch('currentStep', rebuildFieldVisibility);

	$scope.hasFiles = function() {
		return Object.keys($scope.formFiles).length > 0;
	};

	// â”€â”€ File handling â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
	$scope.triggerFile = function(fieldName) {
		var el = document.getElementById('swfile_' + fieldName);
		if (el) el.click();
	};

	$scope.onFileSelect = function(input) {
		var fname = angular.element(input).attr('data-fname');
		if (input.files && input.files[0]) {
			$scope.formFiles[fname]     = input.files[0];
			$scope.formFileNames[fname] = input.files[0].name;
			$scope.$apply();
		}
	};

	// â”€â”€ Validate current wizard step â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
	function validateStep(stepDef) {
		$scope.errors = {};
		var ok = true;
		if (!stepDef) return true;
		if (stepDef.type === 'info') return true;

		if (stepDef.type === 'fields' || stepDef.type === 'document') {
			angular.forEach(stepDef.fields, function(field) {
				if (!$scope.isFieldVisible(field)) return;
				if (!field.required) return;
				if (field.type === 'file') {
					if (!$scope.formFiles[field.name]) {
						$scope.errors[field.name] = true;
						ok = false;
					}
				} else {
					var v = $scope.formData[field.name];
					if (v === undefined || v === null || (typeof v === 'string' && !v.trim())) {
						$scope.errors[field.name] = true;
						ok = false;
					}
				}
			});
		}

		if (stepDef.type === 'appointment') {
			if (!$scope.atc.selectedSlotId) {
				$scope.atc.slotRequired = true;
				ok = false;
			} else {
				$scope.atc.slotRequired = false;
			}
		}
		return ok;
	}

	// â”€â”€ Navigation â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
	$scope.next = function() {
		if (!validateStep($scope.currentStepDef)) return;

		var nextIdx = $scope.currentStep + 1;
		if (nextIdx < $scope.service.steps.length) {
			$scope.currentStep    = nextIdx;
			$scope.currentStepDef = $scope.service.steps[nextIdx];
			if ($scope.currentStepDef.type === 'appointment' &&
				!$scope.atc.slotsLoaded && !$scope.atc.loadingSlots) {
				atcLoadResources($scope.currentStepDef.agenda_type_code);
			}
		} else {
			$scope.summaryRowsCached = $scope.summaryRows();
			$scope.phase = 'summary';
		}
	};

	$scope.back = function() {
		if ($scope.currentStep > 0) {
			$scope.currentStep--;
			$scope.currentStepDef = $scope.service.steps[$scope.currentStep];
		}
	};

	$scope.backToWizard = function() {
		$scope.submitError = null;
		$scope.phase       = 'wizard';
		$scope.currentStep = $scope.service.steps.length - 1;
		$scope.currentStepDef = $scope.service.steps[$scope.currentStep];
	};

	// â”€â”€ Summary rows â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
	$scope.summaryRows = function() {
		if (!$scope.service || !$scope.service.summary_template) return [];
		var rows = [];
		angular.forEach($scope.service.summary_template, function(item) {
			var val = '';
			if (item.value === '_slot_label') {
				if ($scope.atc.selectedSlotId) {
					val = $scope.atc.selectedDateLabel + ' ' +
					      $scope.atc.selectedTimeFrom + 'â€“' + $scope.atc.selectedTimeTo;
					if ($scope.atc.selectedResourceName) {
						val += ' (' + $scope.atc.selectedResourceName + ')';
					}
				} else {
					val = 'â€”';
				}
			} else if (item.fields) {
				var parts = [];
				angular.forEach(item.fields, function(f) {
					if ($scope.formData[f]) parts.push($scope.formData[f]);
				});
				val = parts.join(' ');
			} else if (item.field) {
				val = $scope.formData[item.field] || 'â€”';
			}
			if (val) rows.push({ label: item.label, value: val });
		});
		return rows;
	};

	// â”€â”€ Submit â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
	$scope.submit = function() {
		$scope.submitting  = true;
		$scope.submitError = null;

		var rows = $scope.summaryRows();
		var descLines = [$scope.service.title];
		angular.forEach(rows, function(r) {
			if (r.value && r.value !== 'â€”') descLines.push(r.label + ': ' + r.value);
		});

		var record = {
			ticket_title:        $scope.service.title,
			ticketcategories:    $scope.service.ticket_category || 'General',
			ticketpriorities:    $scope.service.ticket_priority || 'Normal',
			description:         descLines.join('\n'),
			czrm_servizio:       _SRV_MAP[$scope.service.category] || '',
			czrm_categoria:      _CAT_MAP[$scope.service.id]       || '',
			czrm_sottocategoria1: ''
		};

		if ($scope.atc.selectedSlotId) {
			record.agenda_slot_id     = $scope.atc.selectedSlotId;
			record.agenda_resource_id = $scope.atc.selectedResource;
		}

		$api.post('HelpDesk/SaveRecord', { record: record })
			.success(function(savedRecord) {
				if (savedRecord && savedRecord.record) {
					var ticketId = savedRecord.record.id;
					$scope.createdTicketId = ticketId;
					uploadAllFiles(ticketId, function() {
						// After files uploaded: check if this service requires PagoPA payment
						var svcPagopa = $scope.service && $scope.service.pagopa;
						if (svcPagopa && svcPagopa.importo) {
							_initPagopa(ticketId, svcPagopa.importo, svcPagopa.causale);
						} else {
							$scope.submitting = false;
							$scope.phase      = 'success';
						}
					});
				} else {
					$scope.submitting  = false;
					$scope.submitError = (savedRecord && savedRecord.message)
						? savedRecord.message : 'Errore durante il salvataggio.';
				}
			})
			.error(function() {
				$scope.submitting  = false;
				$scope.submitError = 'Errore di rete. Riprova.';
			});
	};

	// ── PagoPA: init (genera IUV e prepara checkout) ─────────────────────────
	function _initPagopa(ticketId, importo, causale) {
		$scope.pagopa.loading = true;
		$scope.pagopa.error   = null;
		$http.post('index.php?module=HelpDesk&api=ProcessPagoPaPayment', {
			action:    'init',
			ticket_id: ticketId,
			importo:   importo,
			causale:   causale
		}).success(function(data) {
			$scope.pagopa.loading = false;
			var r = data && data.result;
			if (r && r.success) {
				$scope.pagopa.iuv          = r.iuv;
				$scope.pagopa.codiceAvviso = r.codice_avviso;
				$scope.pagopa.importo      = r.importo;
				$scope.pagopa.causale      = r.causale;
				$scope.pagopa.checkoutUrl  = r.checkout_url;
				$scope.pagopa.demoMode     = r.demo_mode;
				$scope.submitting          = false;
				$scope.phase               = 'payment';
			} else {
				$scope.submitting  = false;
				$scope.pagopa.error = 'Errore inizializzazione pagamento. Potrai pagare in seguito dalla pratica.';
				$scope.phase = 'success';
			}
		}).error(function() {
			$scope.pagopa.loading = false;
			$scope.submitting     = false;
			$scope.pagopa.error   = 'Errore di rete. Potrai pagare in seguito dalla pratica.';
			$scope.phase = 'success';
		});
	}

	// ── PagoPA: confirm (demo — simula pagamento avvenuto) ───────────────────
	$scope.payPagopa = function() {
		$scope.pagopa.loading = true;
		$scope.pagopa.error   = null;
		$http.post('index.php?module=HelpDesk&api=ProcessPagoPaPayment', {
			action:    'confirm',
			ticket_id: $scope.createdTicketId,
			iuv:       $scope.pagopa.iuv
		}).success(function(data) {
			$scope.pagopa.loading = false;
			var r = data && data.result;
			if (r && r.success) {
				$scope.pagopa.pagato   = true;
				$scope.pagopa.pagatoIl = r.pagato_il;
				$scope.phase = 'success';
			} else {
				$scope.pagopa.error = 'Pagamento non confermato. Riprova o paga dalla pratica.';
			}
		}).error(function() {
			$scope.pagopa.loading = false;
			$scope.pagopa.error   = 'Errore di rete durante la conferma del pagamento.';
		});
	};

	// ── PagoPA: skip (demo — salta il pagamento) ─────────────────────────────
	$scope.skipPayment = function() {
		$scope.phase = 'success';
	};

	function uploadAllFiles(ticketId, onDone) {
		var promises = [];
		angular.forEach($scope.formFiles, function(file, fname) {
			var fd = new FormData();
			fd.append('module',   'HelpDesk');
			fd.append('api',      'UploadAttachment');
			fd.append('parentId', ticketId);
			fd.append(fname, file);
			promises.push(
				$http.post('index.php', fd, {
					transformRequest: angular.identity,
					headers: { 'Content-Type': undefined }
				})
			);
		});

		if (!promises.length) {
			if (onDone) { onDone(); } else { $scope.submitting = false; $scope.phase = 'success'; }
			return;
		}

		$q.all(promises).finally(function() {
			if (onDone) { onDone(); } else {
				$scope.submitting = false;
				$scope.phase      = 'success';
			}
		});
	}

	$scope.goToTicket = function() {
		if ($scope.createdTicketId) {
			window.location.href = 'index.php?module=HelpDesk&view=Detail&id=' + $scope.createdTicketId;
		}
	};

	// â”€â”€ Appointment (slot picker) â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€â”€
	function fmtDate(isoStr) {
		var d = new Date(isoStr);
		return d.toLocaleDateString('it-IT', { weekday: 'short', day: '2-digit', month: '2-digit' });
	}

	function atcLoadResources(agendaTypeCode) {
		if (!agendaTypeCode) return;
		$scope.atc.loadingResources = true;
		$http.get('index.php', {
			params: { module: 'ATCAgenda', api: 'GetResources', agenda_type_code: agendaTypeCode },
			skipInterceptor: true
		}).success(function(data) {
			$scope.atc.loadingResources = false;
			$scope.atc.resources = (data && data.result) ? data.result : [];
		}).error(function() {
			$scope.atc.loadingResources = false;
		});
	}

	function atcLoadSlots(resourceId, agendaTypeCode) {
		if (!resourceId) return;
		$scope.atc.loadingSlots = true;
		$scope.atc.slotsLoaded  = false;
		$scope.atc.days         = [];
		$scope.atc.selectedDay  = null;
		$scope.atc.selectedDaySlots = [];
		$scope.atc.selectedSlotId   = null;

		$http.get('index.php', {
			params: {
				module:            'ATCAgenda',
				api:               'GetSlots',
				resource_id:       resourceId,
				agenda_type_code:  agendaTypeCode || '',
				days_ahead:        30
			},
			skipInterceptor: true
		}).success(function(data) {
			$scope.atc.loadingSlots = false;
			$scope.atc.slotsLoaded  = true;
			var raw  = (data && data.result) ? data.result : [];
			var dmap = {};
			var dord = [];
			angular.forEach(raw, function(s) {
				var day = s.slot_start ? s.slot_start.substring(0, 10) : '';
				if (!day) return;
				if (!dmap[day]) { dmap[day] = []; dord.push(day); }
				var dtS = new Date(s.slot_start);
				var dtE = new Date(s.slot_end);
				dmap[day].push({
					id:       s.id,
					timeFrom: dtS.toLocaleTimeString('it-IT', { hour: '2-digit', minute: '2-digit' }),
					timeTo:   dtE.toLocaleTimeString('it-IT', { hour: '2-digit', minute: '2-digit' }),
					full:     s.booked_count >= s.capacity
				});
			});
			var days = [];
			angular.forEach(dord, function(d) {
				days.push({ date: d, label: fmtDate(d + 'T00:00:00'), slots: dmap[d] });
			});
			$scope.atc.days = days;
			if (days.length > 0) {
				$scope.selectDay(days[0].date);
			}
		}).error(function() {
			$scope.atc.loadingSlots = false;
			$scope.atc.slotsLoaded  = true;
		});
	}

	$scope.onResourceChange = function() {
		var resId = $scope.atc.selectedResource;
		$scope.atc.slotsLoaded  = false;
		$scope.atc.days         = [];
		$scope.atc.selectedDay  = null;
		$scope.atc.selectedDaySlots = [];
		$scope.atc.selectedSlotId   = null;
		$scope.atc.selectedResourceName = '';
		angular.forEach($scope.atc.resources, function(r) {
			if (r.id === resId) $scope.atc.selectedResourceName = r.name;
		});
		if (resId) atcLoadSlots(resId, $scope.currentStepDef.agenda_type_code);
	};

	$scope.selectDay = function(date) {
		$scope.atc.selectedDay       = date;
		$scope.atc.selectedSlotId    = null;
		var day = null;
		angular.forEach($scope.atc.days, function(d) { if (d.date === date) day = d; });
		$scope.atc.selectedDaySlots = day ? day.slots : [];
	};

	$scope.selectSlot = function(slot) {
		if (slot.full) return;
		$scope.atc.selectedSlotId  = slot.id;
		$scope.atc.slotRequired    = false;
		$scope.atc.selectedTimeFrom = slot.timeFrom;
		$scope.atc.selectedTimeTo   = slot.timeTo;
		var d = new Date($scope.atc.selectedDay + 'T00:00:00');
		$scope.atc.selectedDateLabel = d.toLocaleDateString('it-IT', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
	};
}
