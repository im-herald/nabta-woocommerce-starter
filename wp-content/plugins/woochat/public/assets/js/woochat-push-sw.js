/**
 * WooCHAT Push Notification Service Worker
 *
 * Handles push events for browser notifications.
 * Registered by woochat-widget.js when push permission is granted.
 *
 * @package WooCHAT
 */

self.addEventListener( 'push', function ( event ) {
	var data = {};

	if ( event.data ) {
		try {
			data = event.data.json();
		} catch ( e ) {
			data = { title: '', body: event.data.text() };
		}
	}

	var title = data.title || '';
	var options = {
		body: data.body || '',
		icon: data.icon || '',
		data: data.url || '/',
	};

	event.waitUntil( self.registration.showNotification( title, options ) );
});

self.addEventListener( 'notificationclick', function ( event ) {
	event.notification.close();

	var url = event.notification.data || '/';

	event.waitUntil(
		self.clients.matchAll( { type: 'window', includeUncontrolled: true } ).then( function ( clientList ) {
			for ( var i = 0; i < clientList.length; i++ ) {
				if ( clientList[ i ].url === url && 'focus' in clientList[ i ] ) {
					return clientList[ i ].focus();
				}
			}
			if ( self.clients.openWindow ) {
				return self.clients.openWindow( url );
			}
		} )
	);
});