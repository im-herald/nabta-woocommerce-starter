'use strict';

(function() {
	// Shared utilities used by both WoochatInbox and WoochatConversation modules.
	var Utils = {
		escapeDiv: null,

		getStrings: function() {
			var s = {
				loadMore: 'Load older messages',
				internalNote: 'Internal note',
				send: 'Send',
				attachFile: 'Attach file',
				close: 'Close',
				waitingCustomer: 'Waiting for customer',
				reopen: 'Reopen',
				acceptClose: 'Accept close request',
				assignedTo: 'Assigned to',
				unassigned: 'Unassigned',
				assigned: 'Assignment saved.',
				orderHistory: 'Order history',
				noOrderHistory: 'No order history available.',
				noOrderGuest: 'Order history is unavailable for guest customers.',
				sendOrderCard: 'Send confirmation card',
				orderCardSent: 'Confirmation card sent.',
				dismiss: 'Dismiss',
				customerTyping: 'Customer is typing…',
				read: 'Read',
				backToInbox: 'Back to inbox',
				justNow: 'just now',
				minAgo: '%d min ago',
				hourAgo: '%d h ago',
				dayAgo: '%d d ago',
				minSec: '%1$d min %2$d s',
				noConversations: 'No conversations found.',
				loadError: 'Could not load conversations. Retrying…',
				sendError: 'The message could not be sent.',
				uploadError: 'The file could not be uploaded. Check the size and type.',
				guest: 'Guest',
				agent: 'Agent',
				you: 'You',
				order: 'Order',
				total: 'Total',
				status: 'Status',
				cardConfirmed: 'Customer confirmed this order.',
				cardRejected: 'Customer said this is not their order.',
				cardPending: 'Waiting for the customer to confirm.',
				orderSuggestion: 'The customer may be asking about order %1$s (%2$s, %3$s, %4$s). Send a confirmation card?',
				thumbsUp: 'Positive',
				thumbsDown: 'Negative',
				openConversation: 'Open conversation with %s',
				responseUnder5: 'under 5 min',
				responseUnder30: 'under 30 min',
				responseOver30: 'over 30 min',
				statusLabels: {},
			};
			if ( typeof woochatData !== 'undefined' && woochatData.strings ) {
				Object.keys( woochatData.strings ).forEach( function( key ) {
					s[ key ] = woochatData.strings[ key ];
				});
			}
			return s;
		},

		statusLabel: function( status, strings ) {
			if ( strings.statusLabels && strings.statusLabels[ status ] ) {
				return strings.statusLabels[ status ];
			}
			return ( status || '' ).replace( /_/g, ' ' );
		},

		formatTime: function( isoString, strings ) {
			if ( ! isoString ) {
				return '';
			}
			var date = new Date( isoString.replace( ' ', 'T' ) );
			if ( isNaN( date.getTime() ) ) {
				return '';
			}
			var diff = Math.floor( ( Date.now() - date.getTime() ) / 1000 );
			if ( diff < 60 ) {
				return strings.justNow;
			}
			if ( diff < 3600 ) {
				return strings.minAgo.replace( '%d', Math.floor( diff / 60 ) );
			}
			if ( diff < 86400 ) {
				return strings.hourAgo.replace( '%d', Math.floor( diff / 3600 ) );
			}
			return strings.dayAgo.replace( '%d', Math.floor( diff / 86400 ) );
		},

		escapeHTML: function( str ) {
			if ( ! Utils.escapeDiv ) {
				Utils.escapeDiv = document.createElement( 'div' );
			}
			Utils.escapeDiv.textContent = str === null || typeof str === 'undefined' ? '' : String( str );
			return Utils.escapeDiv.innerHTML;
		},

		/**
		 * Turn pre-formatted text that may still carry HTML entities (e.g. a
		 * WooCommerce price "374&nbsp;ج.م" from an older stored card) into plain
		 * text. The result is always passed through escapeHTML() before use.
		 */
		decodeEntities: function( str ) {
			if ( str === null || typeof str === 'undefined' ) {
				return '';
			}
			str = String( str );
			if ( str.indexOf( '&' ) === -1 ) {
				return str;
			}
			if ( ! Utils.decodeArea ) {
				Utils.decodeArea = document.createElement( 'textarea' );
			}
			Utils.decodeArea.innerHTML = str.replace( /</g, '&lt;' ).replace( />/g, '&gt;' );
			return Utils.decodeArea.value;
		},

		apiFetch: function( path, options ) {
			options = options || {};
			var url = woochatData.restUrl + path;
			var config = {
				credentials: 'same-origin',
				headers: {
					'X-WP-Nonce': woochatData.nonce,
				},
			};
			if ( options.method ) {
				config.method = options.method;
			}
			if ( options.body ) {
				config.body = options.body;
				if ( typeof options.body === 'string' ) {
					config.headers['Content-Type'] = 'application/json';
				}
			}
			return fetch( url, config ).then( function( response ) {
				if ( ! response.ok ) {
					var err = new Error( 'HTTP ' + response.status );
					err.status = response.status;
					// Keep the server's own explanation (e.g. "That order does not belong to this customer.") for the notice.
					return response.json().then( function( body ) {
						if ( body && typeof body.message === 'string' && body.message ) {
							err.serverMessage = body.message;
						}
						throw err;
					}, function() {
						throw err;
					} );
				}
				return response.json();
			});
		},
	};

	var strings = Utils.getStrings();

	var WoochatInbox = {
		state: {
			sessions: [],
			page: 1,
			perPage: 20,
			total: 0,
			activeFilter: 'all',
			searchQuery: '',
			sortBy: 'last_activity',
			isLoading: false,
			refreshTimer: null,
		},

		init: function() {
			this.listEl = document.querySelector( '.woochat-inbox__list' );
			if ( ! this.listEl ) {
				return;
			}

			this.loadingEl = document.querySelector( '.woochat-inbox__loading' );
			this.emptyEl = document.querySelector( '.woochat-inbox__empty' );
			this.errorEl = document.querySelector( '.woochat-inbox__error' );
			this.paginationEl = document.querySelector( '.woochat-inbox__pagination' );

			this.bindEvents();
			this.fetchSessions();

			// Live refresh when the heartbeat reports activity.
			var self = this;
			document.addEventListener( 'woochat:sessions-updated', function() {
				clearTimeout( self.state.refreshTimer );
				self.state.refreshTimer = setTimeout( function() {
					self.fetchSessions( true );
				}, 400 );
			});
		},

		bindEvents: function() {
			var self = this;

			var tabsContainer = document.querySelector( '.woochat-inbox__tabs' );
			if ( tabsContainer ) {
				tabsContainer.addEventListener( 'click', function( e ) {
					var btn = e.target.closest( '.woochat-inbox__tab' );
					if ( ! btn ) {
						return;
					}
					self.activateTab( btn );
				});

				tabsContainer.addEventListener( 'keydown', function( e ) {
					var tabs = Array.prototype.slice.call( tabsContainer.querySelectorAll( '.woochat-inbox__tab' ) );
					var active = tabsContainer.querySelector( '.woochat-inbox__tab--active' );
					var idx = tabs.indexOf( active );
					if ( e.key === 'ArrowRight' ) {
						e.preventDefault();
						var next = tabs[ idx + 1 ] || tabs[0];
						self.activateTab( next );
						next.focus();
					} else if ( e.key === 'ArrowLeft' ) {
						e.preventDefault();
						var prev = tabs[ idx - 1 ] || tabs[ tabs.length - 1 ];
						self.activateTab( prev );
						prev.focus();
					} else if ( e.key === 'Enter' || e.key === ' ' ) {
						var focused = document.activeElement.closest( '.woochat-inbox__tab' );
						if ( focused ) {
							e.preventDefault();
							self.activateTab( focused );
						}
					}
				});
			}

			if ( this.listEl ) {
				this.listEl.addEventListener( 'keydown', function( e ) {
					var rows = self.listEl.querySelectorAll( '.woochat-inbox__row' );
					var focused = document.activeElement.closest( '.woochat-inbox__row' );
					var idx = focused ? Array.prototype.slice.call( rows ).indexOf( focused ) : -1;
					if ( e.key === 'ArrowDown' ) {
						e.preventDefault();
						var next = rows[ idx + 1 ] || rows[0];
						if ( next ) {
							next.focus();
						}
					} else if ( e.key === 'ArrowUp' ) {
						e.preventDefault();
						var prev = rows[ idx - 1 ] || rows[ rows.length - 1 ];
						if ( prev ) {
							prev.focus();
						}
					}
				});
			}

			var searchInput = document.querySelector( '.woochat-inbox__search' );
			if ( searchInput ) {
				var debounceTimer;
				searchInput.addEventListener( 'input', function() {
					clearTimeout( debounceTimer );
					debounceTimer = setTimeout( function() {
						self.state.searchQuery = searchInput.value.trim();
						self.state.page = 1;
						self.fetchSessions();
					}, 300 );
				});
			}

			var sortSelect = document.querySelector( '.woochat-inbox__sort' );
			if ( sortSelect ) {
				sortSelect.addEventListener( 'change', function() {
					self.state.sortBy = sortSelect.value;
					self.state.page = 1;
					self.fetchSessions();
				});
			}

			if ( this.paginationEl ) {
				this.paginationEl.addEventListener( 'click', function( e ) {
					var btn = e.target.closest( '[data-page]' );
					if ( ! btn ) {
						return;
					}
					self.state.page = parseInt( btn.dataset.page, 10 );
					self.fetchSessions();
					self.listEl.scrollIntoView( { behavior: 'smooth', block: 'start' } );
				});
			}
		},

		activateTab: function( btn ) {
			var tabsContainer = document.querySelector( '.woochat-inbox__tabs' );
			if ( ! tabsContainer ) {
				return;
			}
			var tabs = tabsContainer.querySelectorAll( '.woochat-inbox__tab' );
			tabs.forEach( function( tab ) {
				tab.classList.remove( 'woochat-inbox__tab--active' );
				tab.setAttribute( 'aria-selected', 'false' );
			});
			btn.classList.add( 'woochat-inbox__tab--active' );
			btn.setAttribute( 'aria-selected', 'true' );
			this.state.activeFilter = btn.dataset.filter;
			this.state.page = 1;
			this.fetchSessions();
		},

		fetchStats: function() {
			Utils.apiFetch( 'dashboard/stats' )
				.then( function( result ) {
					if ( ! result || ! result.success || ! result.data ) {
						return;
					}
					var stats = result.data;
					var totalOpenEl = document.querySelector( '[data-stat="total_open"]' );
					if ( totalOpenEl ) {
						totalOpenEl.textContent = stats.total_open || 0;
					}
					var avgEl = document.querySelector( '[data-stat="avg_response"]' );
					if ( avgEl ) {
						var avg = stats.avg_first_response_seconds;
						if ( avg && avg > 0 ) {
							avgEl.textContent = strings.minSec.replace( '%1$d', Math.floor( avg / 60 ) ).replace( '%2$d', Math.floor( avg % 60 ) );
						} else {
							avgEl.textContent = '—';
						}
					}
					var closedEl = document.querySelector( '[data-stat="closed_today"]' );
					if ( closedEl ) {
						closedEl.textContent = stats.closed_today || 0;
					}
					var perfEl = document.querySelector( '[data-stat="agent_performance"]' );
					if ( perfEl ) {
						var perf = stats.agent_performance || [];
						perfEl.textContent = perf.length ? perf.map( function( p ) {
							return p.agent_name + ': ' + p.chats_handled;
						}).join( ', ' ) : '—';
					}
					var ratingsEl = document.querySelector( '[data-stat="ratings"]' );
					if ( ratingsEl ) {
						var ratings = stats.ratings || {};
						var upSpan = document.createElement( 'span' );
						upSpan.className = 'woochat-inbox__ratings-up';
						upSpan.textContent = strings.thumbsUp + ': ' + ( ratings.thumbs_up || 0 );
						var downSpan = document.createElement( 'span' );
						downSpan.className = 'woochat-inbox__ratings-down';
						downSpan.textContent = strings.thumbsDown + ': ' + ( ratings.thumbs_down || 0 );
						ratingsEl.innerHTML = '';
						ratingsEl.appendChild( upSpan );
						ratingsEl.appendChild( downSpan );
					}
				} )
				.catch( function() {} );
		},

		fetchSessions: function( silent ) {
			var self = this;

			if ( this.state.isLoading ) {
				return;
			}

			this.state.isLoading = true;
			if ( ! silent ) {
				this.showLoading();
			}

			var query = '?page=' + encodeURIComponent( this.state.page ) +
				'&per_page=' + encodeURIComponent( this.state.perPage ) +
				'&sort=' + encodeURIComponent( this.state.sortBy );

			if ( this.state.activeFilter !== 'all' ) {
				query += '&status=' + encodeURIComponent( this.state.activeFilter );
			}

			if ( this.state.searchQuery ) {
				query += '&search=' + encodeURIComponent( this.state.searchQuery );
			}

			Utils.apiFetch( 'sessions/list' + query )
				.then( function( result ) {
					self.state.isLoading = false;
					if ( result && result.success && result.data ) {
						self.state.sessions = result.data.sessions || [];
						self.state.total = result.data.pagination ? result.data.pagination.total : 0;
						self.renderSessions();
						self.renderPagination();
						self.fetchStats();
					} else {
						self.showError();
					}
				} )
				.catch( function() {
					self.state.isLoading = false;
					self.showError();
					setTimeout( function() {
						self.fetchSessions();
					}, 8000 );
				} );
		},

		renderSessions: function() {
			var self = this;

			if ( ! this.listEl ) {
				return;
			}

			this.hideLoading();

			var emptyDefault = this.emptyEl.querySelector( '.woochat-inbox__empty-default' );
			var emptyAi = this.emptyEl.querySelector( '.woochat-inbox__empty-ai' );
			if ( emptyDefault ) {
				emptyDefault.style.display = 'block';
			}
			if ( emptyAi ) {
				emptyAi.style.display = 'none';
			}

			if ( this.state.sessions.length === 0 ) {
				this.listEl.style.display = 'none';
				this.emptyEl.style.display = 'block';
				if ( this.state.activeFilter === 'ai' ) {
					if ( emptyDefault ) {
						emptyDefault.style.display = 'none';
					}
					if ( emptyAi ) {
						emptyAi.style.display = 'block';
					}
				}
				return;
			}

			this.listEl.style.display = 'block';
			this.emptyEl.style.display = 'none';
			this.listEl.innerHTML = '';

			this.state.sessions.forEach( function( session ) {
				var row = document.createElement( 'div' );
				row.className = 'woochat-inbox__row';
				row.setAttribute( 'data-session-id', session.id );
				row.setAttribute( 'role', 'button' );
				row.setAttribute( 'tabindex', '0' );

				var customerName = session.customer_name || session.guest_name || strings.guest;
				row.setAttribute( 'aria-label', strings.openConversation.replace( '%s', customerName ) );

				if ( session.unread_count > 0 ) {
					row.classList.add( 'woochat-inbox__row--unread' );
				}

				var agentName = session.agent_name || strings.unassigned;
				var preview = session.last_message || '';
				if ( preview.length > 80 ) {
					preview = preview.substring( 0, 80 ) + '…';
				}

				var responseClass = '';
				var responseText = '';
				if ( session.waiting_seconds !== null && session.status !== 'closed' ) {
					var seconds = parseInt( session.waiting_seconds, 10 );
					if ( seconds < 300 ) {
						responseClass = 'woochat-inbox__response--green';
						responseText = strings.responseUnder5;
					} else if ( seconds < 1800 ) {
						responseClass = 'woochat-inbox__response--amber';
						responseText = strings.responseUnder30;
					} else {
						responseClass = 'woochat-inbox__response--red';
						responseText = strings.responseOver30;
					}
				}

				var initial = ( customerName || '?' ).trim().charAt( 0 ).toUpperCase();
				var timeText = Utils.formatTime( session.last_message_at || session.created_at, strings );
				var unread = session.unread_count > 0 ? '<span class="woochat-inbox__unread-count">' + parseInt( session.unread_count, 10 ) + '</span>' : '';

				row.innerHTML =
					'<div class="woochat-inbox__customer">' +
						'<span class="woochat-inbox__customer-avatar woochat-inbox__customer-avatar--initial" aria-hidden="true">' + Utils.escapeHTML( initial ) + '</span>' +
						'<span class="woochat-inbox__customer-name">' + Utils.escapeHTML( customerName ) + '</span>' + unread +
					'</div>' +
					'<div class="woochat-inbox__preview">' + Utils.escapeHTML( preview ) + '</div>' +
					'<div class="woochat-inbox__time">' + Utils.escapeHTML( timeText ) + '</div>' +
					'<div class="woochat-inbox__status-wrapper">' +
						'<span class="woochat-inbox__status woochat-inbox__status--' + Utils.escapeHTML( session.status ) + '">' + Utils.escapeHTML( Utils.statusLabel( session.status, strings ) ) + '</span>' +
					'</div>' +
					'<div class="woochat-inbox__agent">' + Utils.escapeHTML( agentName ) + '</div>' +
					( responseClass ? '<div class="woochat-inbox__response ' + responseClass + '">' + Utils.escapeHTML( responseText ) + '</div>' : '' );

				var open = function() {
					window.location.href = 'admin.php?page=woochat-conversations&session=' + encodeURIComponent( session.id );
				};
				row.addEventListener( 'click', open );
				row.addEventListener( 'keydown', function( e ) {
					if ( e.key === 'Enter' || e.key === ' ' ) {
						e.preventDefault();
						open();
					}
				});

				self.listEl.appendChild( row );
			});
		},

		renderPagination: function() {
			if ( ! this.paginationEl ) {
				return;
			}

			var totalPages = Math.ceil( this.state.total / this.state.perPage );
			if ( totalPages <= 1 ) {
				this.paginationEl.innerHTML = '';
				return;
			}

			var html = '';
			var current = this.state.page;
			var maxShown = 5;
			var start = Math.max( 1, current - Math.floor( maxShown / 2 ) );
			var end = Math.min( totalPages, start + maxShown - 1 );

			if ( end - start + 1 < maxShown ) {
				start = Math.max( 1, end - maxShown + 1 );
			}

			if ( current > 1 ) {
				html += '<button type="button" class="button" data-page="' + ( current - 1 ) + '">&lsaquo;</button>';
			}

			for ( var i = start; i <= end; i++ ) {
				var active = i === current ? ' class="button active" aria-current="page"' : ' class="button"';
				html += '<button type="button"' + active + ' data-page="' + i + '">' + i + '</button>';
			}

			if ( current < totalPages ) {
				html += '<button type="button" class="button" data-page="' + ( current + 1 ) + '">&rsaquo;</button>';
			}

			this.paginationEl.innerHTML = html;
		},

		showLoading: function() {
			if ( this.loadingEl ) {
				this.loadingEl.style.display = 'block';
			}
			if ( this.listEl ) {
				this.listEl.style.display = 'none';
			}
			if ( this.emptyEl ) {
				this.emptyEl.style.display = 'none';
			}
			if ( this.errorEl ) {
				this.errorEl.style.display = 'none';
			}
		},

		hideLoading: function() {
			if ( this.loadingEl ) {
				this.loadingEl.style.display = 'none';
			}
		},

		showError: function() {
			if ( this.errorEl ) {
				this.errorEl.style.display = 'block';
			}
			if ( this.listEl ) {
				this.listEl.style.display = 'none';
			}
			if ( this.emptyEl ) {
				this.emptyEl.style.display = 'none';
			}
			if ( this.loadingEl ) {
				this.loadingEl.style.display = 'none';
			}
		},
	};

	var WoochatConversation = {
		state: {
			sessionId: null,
			messages: [],
			currentStatus: '',
			customerIsTyping: false,
			quickReplies: [],
			orderSuggestion: null,
			isInternalNote: false,
			messagesPage: 1,
			hasMore: false,
			showQuickReplies: false,
			quickReplyIndex: -1,
			quickReplyFilter: '',
			dismissedOrderSuggestions: {},
			lastMessageId: 0,
			typingTimer: null,
			typingSent: false,
			refreshing: false,
		},

		init: function() {
			var wrap = document.querySelector( '.woochat-conversation' );
			var thread = document.querySelector( '.woochat-conversation__thread' );
			if ( ! wrap || ! thread ) {
				return;
			}

			var urlParams = new URLSearchParams( window.location.search );
			this.state.sessionId = parseInt( urlParams.get( 'session' ), 10 ) || parseInt( wrap.dataset.sessionId, 10 );
			if ( ! this.state.sessionId ) {
				return;
			}
			this.state.currentStatus = wrap.dataset.status || 'open';

			this.wrapEl = wrap;
			this.threadEl = thread;
			this.loadMoreBtn = thread.querySelector( '.woochat-conversation__load-more' );
			this.inputEl = document.querySelector( '.woochat-conversation__input' );
			this.sendBtn = document.querySelector( '.woochat-conversation__send' );
			this.uploadBtn = document.querySelector( '.woochat-conversation__upload' );
			this.fileInput = document.querySelector( '.woochat-conversation__file-input' );
			this.quickRepliesEl = document.querySelector( '.woochat-conversation__quick-replies' );
			this.orderSuggestionEl = document.querySelector( '.woochat-conversation__order-suggestion' );
			this.noticeEl = document.querySelector( '.woochat-conversation__notice' );
			this.typingEl = document.querySelector( '.woochat-conversation__typing' );
			this.noteToggle = document.getElementById( 'internal-note-toggle' );
			this.agentSelect = document.querySelector( '.woochat-conversation__agent-select' );
			this.controlsEl = document.querySelector( '[data-status-controls]' );
			this.statusPill = document.querySelector( '[data-status-pill]' );

			this.bindEvents();
			this.updateStatusControls();
			this.fetchMessages( 1 );
			this.markRead();
			this.fetchQuickReplies();
			if ( woochatData.orderCardsEnabled ) {
				this.fetchOrderSuggestion();
			}

			var self = this;
			document.addEventListener( 'woochat:typing', function( e ) {
				self.setCustomerTyping( !! ( e.detail && e.detail.isTyping ) );
			});

			// Live thread: the heartbeat tells us when this session changed.
			document.addEventListener( 'woochat:sessions-updated', function( e ) {
				var updated = e.detail || {};
				if ( updated[ self.state.sessionId ] ) {
					self.refresh();
				}
			});
			document.addEventListener( 'woochat:status-changes', function( e ) {
				( e.detail || [] ).forEach( function( change ) {
					if ( change.session_id === self.state.sessionId && change.new_status ) {
						self.setStatus( change.new_status );
						self.refresh();
					}
				});
			});

			document.addEventListener( 'visibilitychange', function() {
				if ( ! document.hidden ) {
					self.refresh();
					self.markRead();
				}
			});

			this.bindOrderSidebar();
		},

		notice: function( text, isError ) {
			if ( ! this.noticeEl ) {
				return;
			}
			var self = this;
			this.noticeEl.textContent = text;
			this.noticeEl.classList.toggle( 'woochat-conversation__notice--error', !! isError );
			this.noticeEl.style.display = text ? 'block' : 'none';
			clearTimeout( this.noticeTimer );
			if ( text && ! isError ) {
				this.noticeTimer = setTimeout( function() {
					self.noticeEl.style.display = 'none';
				}, 4000 );
			}
		},

		markRead: function() {
			Utils.apiFetch( 'sessions/' + this.state.sessionId + '/read', { method: 'POST', body: '{}' } ).catch( function() {} );
		},

		bindEvents: function() {
			var self = this;

			if ( this.loadMoreBtn ) {
				this.loadMoreBtn.addEventListener( 'click', function() {
					self.state.messagesPage++;
					self.fetchMessages( self.state.messagesPage );
				});
			}

			if ( this.sendBtn ) {
				this.sendBtn.addEventListener( 'click', function() {
					self.sendMessage();
				});
			}

			if ( this.inputEl ) {
				this.inputEl.addEventListener( 'keydown', function( e ) {
					if ( e.key === '/' && self.inputEl.value === '' && woochatData.quickRepliesEnabled ) {
						self.state.showQuickReplies = true;
						self.state.quickReplyIndex = -1;
						self.state.quickReplyFilter = '';
						self.renderQuickReplies();
						return;
					}

					if ( e.key === 'Enter' && ! e.shiftKey ) {
						if ( self.state.showQuickReplies && self.state.quickReplyIndex >= 0 ) {
							e.preventDefault();
							var items = self.quickRepliesEl.querySelectorAll( '.woochat-conversation__quick-reply' );
							if ( items[ self.state.quickReplyIndex ] ) {
								items[ self.state.quickReplyIndex ].click();
							}
							return;
						}
						e.preventDefault();
						self.sendMessage();
					}
					if ( e.key === 'Escape' ) {
						self.hideQuickReplies();
					}
					if ( e.key === 'ArrowDown' && self.state.showQuickReplies ) {
						e.preventDefault();
						var downItems = self.quickRepliesEl.querySelectorAll( '.woochat-conversation__quick-reply' );
						self.state.quickReplyIndex = Math.min( self.state.quickReplyIndex + 1, downItems.length - 1 );
						self.renderQuickReplies();
					}
					if ( e.key === 'ArrowUp' && self.state.showQuickReplies ) {
						e.preventDefault();
						self.state.quickReplyIndex = Math.max( self.state.quickReplyIndex - 1, 0 );
						self.renderQuickReplies();
					}
				});

				this.inputEl.addEventListener( 'input', function() {
					self.handleInput();
					self.sendTyping();
				});
			}

			if ( this.uploadBtn && this.fileInput ) {
				this.uploadBtn.addEventListener( 'click', function() {
					self.fileInput.click();
				});
				this.fileInput.addEventListener( 'change', function() {
					if ( self.fileInput.files.length > 0 ) {
						self.uploadFile( self.fileInput.files[0] );
						self.fileInput.value = '';
					}
				});
			}

			if ( this.noteToggle ) {
				this.noteToggle.addEventListener( 'change', function() {
					self.state.isInternalNote = self.noteToggle.checked;
					self.inputEl.classList.toggle( 'woochat-conversation__input--note', self.state.isInternalNote );
				});
			}

			if ( this.agentSelect ) {
				this.agentSelect.addEventListener( 'change', function() {
					var agentId = parseInt( self.agentSelect.value, 10 ) || 0;
					Utils.apiFetch( 'sessions/' + self.state.sessionId + '/assign', {
						method: 'POST',
						body: JSON.stringify( { agent_id: agentId } ),
					} ).then( function() {
						self.notice( strings.assigned );
					} ).catch( function() {
						self.notice( strings.sendError, true );
					} );
				});
			}

			if ( this.controlsEl ) {
				this.controlsEl.addEventListener( 'click', function( e ) {
					var btn = e.target.closest( 'button[data-status]' );
					if ( ! btn ) {
						return;
					}
					var newStatus = btn.dataset.status;
					btn.disabled = true;
					Utils.apiFetch( 'sessions/' + self.state.sessionId + '/status', {
						method: 'POST',
						body: JSON.stringify( { status: newStatus } ),
					} ).then( function( res ) {
						btn.disabled = false;
						if ( res && res.success ) {
							self.setStatus( newStatus );
							if ( res.data && res.data.system_message && res.data.system_message.id ) {
								self.appendMessages( [ res.data.system_message ] );
							}
						}
					} ).catch( function() {
						btn.disabled = false;
						self.notice( strings.sendError, true );
					} );
				});
			}
		},

		setStatus: function( status ) {
			this.state.currentStatus = status;
			if ( this.wrapEl ) {
				this.wrapEl.dataset.status = status;
			}
			if ( this.statusPill ) {
				this.statusPill.className = 'woochat-conversation__status woochat-conversation__status--' + status;
				this.statusPill.textContent = Utils.statusLabel( status, strings );
			}
			this.updateStatusControls();
		},

		sendTyping: function() {
			if ( ! woochatData.typingEnabled || this.state.currentStatus === 'closed' ) {
				return;
			}
			var self = this;
			if ( ! this.state.typingSent ) {
				this.state.typingSent = true;
				Utils.apiFetch( 'sessions/' + this.state.sessionId + '/typing', { method: 'POST', body: JSON.stringify( { is_typing: true } ) } ).catch( function() {} );
				setTimeout( function() {
					self.state.typingSent = false;
				}, 3000 );
			}
			clearTimeout( this.state.typingTimer );
			this.state.typingTimer = setTimeout( function() {
				Utils.apiFetch( 'sessions/' + self.state.sessionId + '/typing', { method: 'POST', body: JSON.stringify( { is_typing: false } ) } ).catch( function() {} );
			}, 4000 );
		},

		fetchQuickReplies: function() {
			var self = this;
			if ( ! woochatData.quickRepliesEnabled ) {
				return;
			}
			Utils.apiFetch( 'quick-replies' ).then( function( res ) {
				if ( res && res.success && res.data && res.data.quick_replies ) {
					self.state.quickReplies = res.data.quick_replies;
				}
			} ).catch( function() {} );
		},

		fetchMessages: function( page ) {
			var self = this;
			Utils.apiFetch( 'sessions/' + this.state.sessionId + '/messages?page=' + page + '&per_page=20' )
				.then( function( res ) {
					if ( res && res.success && res.data ) {
						var msgs = res.data.messages || [];
						msgs.reverse();
						if ( page === 1 ) {
							self.state.messages = msgs;
						} else {
							self.state.messages = msgs.concat( self.state.messages );
						}
						self.state.hasMore = res.data.pagination ? ( res.data.pagination.page < res.data.pagination.total_pages ) : false;
						if ( self.loadMoreBtn ) {
							self.loadMoreBtn.style.display = self.state.hasMore ? 'block' : 'none';
						}
						self.trackLastId();
						self.renderMessages();
						if ( page === 1 ) {
							self.scrollToBottom();
						}
						if ( res.data.session_status && res.data.session_status !== self.state.currentStatus ) {
							self.setStatus( res.data.session_status );
						}
					}
				} )
				.catch( function() {} );
		},

		trackLastId: function() {
			var max = 0;
			this.state.messages.forEach( function( m ) {
				var id = parseInt( m.id, 10 );
				if ( id && id > max ) {
					max = id;
				}
			});
			if ( max > this.state.lastMessageId ) {
				this.state.lastMessageId = max;
			}
		},

		refresh: function() {
			var self = this;
			if ( this.state.refreshing ) {
				return;
			}
			this.state.refreshing = true;
			Utils.apiFetch( 'sessions/' + this.state.sessionId + '/messages?since=' + this.state.lastMessageId + '&per_page=50' )
				.then( function( res ) {
					self.state.refreshing = false;
					if ( res && res.success && res.data ) {
						self.appendMessages( res.data.messages || [] );
						if ( res.data.session_status && res.data.session_status !== self.state.currentStatus ) {
							self.setStatus( res.data.session_status );
						}
						// Read receipts: re-render so "Read" labels appear.
						if ( res.data.last_read_message_id ) {
							var changed = false;
							self.state.messages.forEach( function( m ) {
								if ( m.sender_type === 'agent' && ! m.read_at && parseInt( m.id, 10 ) <= res.data.last_read_message_id ) {
									m.read_at = new Date().toISOString();
									changed = true;
								}
							});
							if ( changed ) {
								self.renderMessages();
							}
						}
					}
				} )
				.catch( function() {
					self.state.refreshing = false;
				} );
		},

		appendMessages: function( msgs ) {
			if ( ! msgs || ! msgs.length ) {
				return;
			}
			var self = this;
			var existing = {};
			this.state.messages.forEach( function( m ) {
				existing[ m.id ] = true;
			});
			var added = 0;
			var hasCustomer = false;
			msgs.forEach( function( m ) {
				if ( ! existing[ m.id ] ) {
					self.state.messages.push( m );
					existing[ m.id ] = true;
					added++;
					if ( m.sender_type === 'customer' ) {
						hasCustomer = true;
					}
				}
			});
			if ( added ) {
				this.trackLastId();
				var nearBottom = this.threadEl.scrollHeight - this.threadEl.scrollTop - this.threadEl.clientHeight < 80;
				this.renderMessages();
				if ( nearBottom ) {
					this.scrollToBottom();
				}
				if ( hasCustomer && ! document.hidden ) {
					this.markRead();
				}
			}
		},

		renderMessages: function() {
			var self = this;
			if ( ! this.threadEl ) {
				return;
			}

			var loadMore = this.loadMoreBtn;
			this.threadEl.innerHTML = '';
			if ( loadMore ) {
				this.threadEl.appendChild( loadMore );
			}

			this.state.messages.forEach( function( msg ) {
				var el = document.createElement( 'div' );
				var typeClass = ( msg.type || 'text' ).replace( /_/g, '-' );
				var classes = [ 'woochat-conversation__message', 'woochat-conversation__message--' + msg.sender_type, 'woochat-conversation__message--' + typeClass ];
				if ( msg._error ) {
					classes.push( 'woochat-conversation__message--error' );
				}
				el.className = classes.join( ' ' );
				el.setAttribute( 'data-message-id', msg.id );

				var html = '';
				if ( msg.type === 'internal_note' ) {
					html += '<span class="woochat-conversation__message-badge">' + Utils.escapeHTML( strings.internalNote ) + '</span>';
				}

				if ( msg.sender_type === 'customer' || msg.sender_type === 'agent' ) {
					var senderName = msg.sender_name || ( msg.sender_type === 'agent' ? strings.agent : strings.guest );
					html += '<div class="woochat-conversation__message-sender">' + Utils.escapeHTML( senderName ) + '</div>';
				}

				if ( msg.type === 'order_card' && msg.metadata ) {
					var meta = msg.metadata;
					if ( typeof meta === 'string' ) {
						try { meta = JSON.parse( meta ); } catch ( ex ) { meta = null; }
					}
					if ( meta ) {
						var responseText = strings.cardPending;
						if ( meta.response === 'confirmed' ) {
							responseText = strings.cardConfirmed;
						} else if ( meta.response === 'rejected' ) {
							responseText = strings.cardRejected;
						}
						html += '<div class="woochat-conversation__order-card">';
						html += '<strong>' + Utils.escapeHTML( strings.order + ' ' + ( meta.order_number || '' ) ) + '</strong>';
						html += '<div>' + Utils.escapeHTML( meta.order_date || '' ) + '</div>';
						html += '<div>' + Utils.escapeHTML( meta.product_summary || '' ) + '</div>';
						html += '<div>' + Utils.escapeHTML( strings.total + ': ' + Utils.decodeEntities( meta.total ) ) + '</div>';
						html += '<div>' + Utils.escapeHTML( strings.status + ': ' + ( meta.status_label || meta.status || '' ) ) + '</div>';
						html += '<div class="woochat-conversation__order-card-response">' + Utils.escapeHTML( responseText ) + '</div>';
						html += '</div>';
					}
				} else if ( msg.type === 'file' || msg.type === 'image' ) {
					var href = msg.file_path || '#';
					if ( msg.type === 'image' && msg.file_path ) {
						html += '<a href="' + Utils.escapeHTML( href ) + '" target="_blank" rel="noopener"><img class="woochat-conversation__image" src="' + Utils.escapeHTML( href ) + '" alt="' + Utils.escapeHTML( msg.file_name || '' ) + '"></a>';
					} else {
						html += '<a href="' + Utils.escapeHTML( href ) + '" target="_blank" rel="noopener">' + Utils.escapeHTML( msg.file_name || msg.content ) + '</a>';
					}
				} else {
					html += '<div class="woochat-conversation__message-content">' + Utils.escapeHTML( msg.content ) + '</div>';
				}

				html += '<div class="woochat-conversation__message-time">' + Utils.escapeHTML( Utils.formatTime( msg.created_at, strings ) ) + '</div>';

				if ( msg.sender_type === 'agent' && msg.read_at && msg.type !== 'internal_note' ) {
					html += '<div class="woochat-conversation__message-read">' + Utils.escapeHTML( strings.read ) + '</div>';
				}
				if ( msg._error ) {
					html += '<div class="woochat-conversation__message-read">' + Utils.escapeHTML( strings.sendError ) + '</div>';
				}

				el.innerHTML = html;
				self.threadEl.appendChild( el );
			});
		},

		sendMessage: function() {
			var self = this;
			if ( this.state.currentStatus === 'closed' ) {
				return;
			}
			var text = this.inputEl.value.trim();
			if ( ! text ) {
				return;
			}

			var type = this.state.isInternalNote ? 'internal_note' : 'text';
			var tempId = 'temp-' + Date.now();

			var optimisticMsg = {
				id: tempId,
				sender_type: 'agent',
				sender_name: woochatData.currentUserName || strings.agent,
				type: type,
				content: text,
				created_at: new Date().toISOString(),
				read_at: null,
			};
			this.state.messages.push( optimisticMsg );
			this.renderMessages();
			this.scrollToBottom();
			this.inputEl.value = '';
			clearTimeout( this.state.typingTimer );

			Utils.apiFetch( 'sessions/' + this.state.sessionId + '/messages', {
				method: 'POST',
				body: JSON.stringify( { content: text, type: type } ),
			} ).then( function( res ) {
				if ( res && res.success && res.data ) {
					var serverMsg = res.data.message || res.data;
					var idx = self.state.messages.findIndex( function( m ) {
						return m.id === tempId;
					});
					if ( idx !== -1 ) {
						self.state.messages[ idx ] = serverMsg;
						self.trackLastId();
						self.renderMessages();
					}
					if ( res.data.session_status ) {
						self.setStatus( res.data.session_status );
					}
					if ( self.agentSelect && ! parseInt( self.agentSelect.value, 10 ) && type !== 'internal_note' ) {
						self.agentSelect.value = String( woochatData.currentUserId );
					}
				}
			} ).catch( function() {
				var idx = self.state.messages.findIndex( function( m ) {
					return m.id === tempId;
				});
				if ( idx !== -1 ) {
					self.state.messages[ idx ]._error = true;
					self.renderMessages();
				}
				self.notice( strings.sendError, true );
			} );
		},

		uploadFile: function( file ) {
			var self = this;
			var ext = ( file.name.split( '.' ).pop() || '' ).toLowerCase();
			if ( ( woochatData.uploadMaxSize && file.size > woochatData.uploadMaxSize ) || ( woochatData.allowedExtensions && woochatData.allowedExtensions.length && woochatData.allowedExtensions.indexOf( ext ) === -1 ) ) {
				this.notice( strings.uploadError, true );
				return;
			}
			var fd = new FormData();
			fd.append( 'content', file.name );
			fd.append( 'file', file );

			fetch( woochatData.restUrl + 'sessions/' + this.state.sessionId + '/messages', {
				method: 'POST',
				credentials: 'same-origin',
				headers: {
					'X-WP-Nonce': woochatData.nonce,
				},
				body: fd,
			} ).then( function( response ) {
				if ( ! response.ok ) {
					throw new Error( 'HTTP ' + response.status );
				}
				return response.json();
			} ).then( function( res ) {
				if ( res && res.success && res.data ) {
					self.appendMessages( [ res.data.message || res.data ] );
					self.scrollToBottom();
				}
			} ).catch( function() {
				self.notice( strings.uploadError, true );
			} );
		},

		handleInput: function() {
			var val = this.inputEl.value;
			if ( this.state.showQuickReplies && val.startsWith( '/' ) ) {
				this.state.quickReplyFilter = val.substring( 1 ).toLowerCase();
				this.renderQuickReplies();
			} else if ( this.state.showQuickReplies && ! val.startsWith( '/' ) ) {
				this.hideQuickReplies();
			}
		},

		renderQuickReplies: function() {
			if ( ! this.quickRepliesEl ) {
				return;
			}

			var filter = this.state.quickReplyFilter;
			var matches = this.state.quickReplies.filter( function( qr ) {
				return ! filter || qr.title.toLowerCase().indexOf( filter ) !== -1 || qr.content.toLowerCase().indexOf( filter ) !== -1;
			});

			if ( matches.length === 0 ) {
				this.hideQuickReplies();
				return;
			}

			this.quickRepliesEl.style.display = 'block';
			this.quickRepliesEl.innerHTML = '';
			var self = this;

			matches.forEach( function( qr, index ) {
				var item = document.createElement( 'div' );
				item.className = 'woochat-conversation__quick-reply';
				item.setAttribute( 'role', 'option' );
				item.setAttribute( 'tabindex', '0' );
				item.setAttribute( 'aria-selected', index === self.state.quickReplyIndex ? 'true' : 'false' );
				if ( index === self.state.quickReplyIndex ) {
					item.classList.add( 'woochat-conversation__quick-reply--active' );
				}
				item.innerHTML = '<div class="woochat-conversation__quick-reply-title">' + Utils.escapeHTML( qr.title ) + '</div>' +
					'<div class="woochat-conversation__quick-reply-preview">' + Utils.escapeHTML( qr.content.substring( 0, 60 ) ) + '</div>';
				item.addEventListener( 'click', function() {
					self.selectQuickReply( qr );
				});
				self.quickRepliesEl.appendChild( item );
			});
		},

		hideQuickReplies: function() {
			this.state.showQuickReplies = false;
			this.state.quickReplyIndex = -1;
			if ( this.quickRepliesEl ) {
				this.quickRepliesEl.style.display = 'none';
			}
		},

		selectQuickReply: function( qr ) {
			this.inputEl.value = qr.content;
			this.hideQuickReplies();
			this.inputEl.focus();
		},

		/**
		 * Show/hide "Customer is typing…". The server flag lives 5 s; the
		 * heartbeat that carries it ticks every 15 s and quiet ticks carry no
		 * payload, so the indicator also expires on its own after TYPING_TTL_MS.
		 */
		TYPING_TTL_MS: 8000,

		setCustomerTyping: function( isTyping ) {
			var self = this;
			clearTimeout( this.state.customerTypingExpiry );
			this.state.customerIsTyping = isTyping;
			this.updateTypingIndicator();
			if ( isTyping ) {
				this.state.customerTypingExpiry = setTimeout( function() {
					self.state.customerIsTyping = false;
					self.updateTypingIndicator();
				}, this.TYPING_TTL_MS );
			}
		},

		updateTypingIndicator: function() {
			if ( this.typingEl ) {
				this.typingEl.style.display = this.state.customerIsTyping ? 'block' : 'none';
			}
		},

		updateStatusControls: function() {
			var status = this.state.currentStatus;
			if ( this.controlsEl ) {
				this.controlsEl.querySelectorAll( 'button[data-status]' ).forEach( function( btn ) {
					var showFor = ( btn.dataset.showFor || '' ).split( ' ' );
					btn.style.display = showFor.indexOf( status ) !== -1 ? 'inline-block' : 'none';
				});
			}
			var closed = status === 'closed';
			[ this.inputEl, this.sendBtn, this.uploadBtn ].forEach( function( el ) {
				if ( el ) {
					el.disabled = closed;
				}
			});
		},

		scrollToBottom: function() {
			if ( this.threadEl ) {
				this.threadEl.scrollTop = this.threadEl.scrollHeight;
			}
		},

		fetchOrderSuggestion: function() {
			var self = this;
			Utils.apiFetch( 'sessions/' + this.state.sessionId + '/order-suggestion' )
				.then( function( res ) {
					if ( res && res.success && res.data && res.data.suggestion ) {
						self.state.orderSuggestion = res.data.suggestion;
						self.renderOrderSuggestion();
					}
				} )
				.catch( function() {} );
		},

		sendOrderCard: function( orderId, onDone ) {
			var self = this;
			Utils.apiFetch( 'sessions/' + this.state.sessionId + '/messages', {
				method: 'POST',
				body: JSON.stringify( {
					type: 'order_card',
					content: '',
					metadata: { order_id: orderId },
				} ),
			} ).then( function( res ) {
				if ( res && res.success && res.data && res.data.message ) {
					self.appendMessages( [ res.data.message ] );
					self.scrollToBottom();
				}
				self.notice( strings.orderCardSent );
				if ( onDone ) {
					onDone();
				}
			} ).catch( function( err ) {
				self.notice( ( err && err.serverMessage ) || strings.sendError, true );
			} );
		},

		renderOrderSuggestion: function() {
			if ( ! this.orderSuggestionEl || ! this.state.orderSuggestion || this.state.currentStatus === 'closed' ) {
				return;
			}
			var s = this.state.orderSuggestion;
			if ( this.state.dismissedOrderSuggestions[ s.order_id ] ) {
				return;
			}

			var self = this;
			var text = strings.orderSuggestion
				.replace( '%1$s', s.order_number || '' )
				.replace( '%2$s', s.order_date || '' )
				.replace( '%3$s', s.product_summary || '' )
				.replace( '%4$s', Utils.decodeEntities( s.total ) );

			this.orderSuggestionEl.style.display = 'block';
			this.orderSuggestionEl.innerHTML =
				'<div class="woochat-conversation__order-banner">' +
					'<p>' + Utils.escapeHTML( text ) + '</p>' +
					'<button type="button" class="button button-primary woochat-conversation__btn-send-card">' + Utils.escapeHTML( strings.sendOrderCard ) + '</button> ' +
					'<button type="button" class="button woochat-conversation__btn-dismiss">' + Utils.escapeHTML( strings.dismiss ) + '</button>' +
				'</div>';

			this.orderSuggestionEl.querySelector( '.woochat-conversation__btn-send-card' ).addEventListener( 'click', function() {
				self.sendOrderCard( s.order_id, function() {
					self.orderSuggestionEl.style.display = 'none';
				} );
			});

			this.orderSuggestionEl.querySelector( '.woochat-conversation__btn-dismiss' ).addEventListener( 'click', function() {
				self.state.dismissedOrderSuggestions[ s.order_id ] = true;
				self.orderSuggestionEl.style.display = 'none';
			});
		},

		bindOrderSidebar: function() {
			var self = this;
			var orderHeaders = document.querySelectorAll( '.woochat-conversation__order-header' );
			orderHeaders.forEach( function( header ) {
				var toggle = function() {
					var orderEl = header.closest( '.woochat-conversation__order' );
					if ( ! orderEl ) {
						return;
					}
					var details = orderEl.querySelector( '.woochat-conversation__order-details' );
					if ( details ) {
						var isVisible = details.style.display === 'block';
						details.style.display = isVisible ? 'none' : 'block';
						header.classList.toggle( 'woochat-conversation__order-header--expanded', ! isVisible );
						header.setAttribute( 'aria-expanded', isVisible ? 'false' : 'true' );
					}
				};
				header.addEventListener( 'click', toggle );
				header.addEventListener( 'keydown', function( e ) {
					if ( e.key === 'Enter' || e.key === ' ' ) {
						e.preventDefault();
						toggle();
					}
				});
			});

			document.querySelectorAll( '.woochat-conversation__sidebar .woochat-conversation__btn-send-card' ).forEach( function( btn ) {
				btn.addEventListener( 'click', function() {
					var orderId = parseInt( btn.dataset.orderId, 10 );
					if ( ! orderId ) {
						return;
					}
					btn.disabled = true;
					self.sendOrderCard( orderId, function() {
						btn.disabled = false;
					} );
				});
			});
		},
	};

	document.addEventListener( 'DOMContentLoaded', function() {
		WoochatInbox.init();
		WoochatConversation.init();
	});
})();
