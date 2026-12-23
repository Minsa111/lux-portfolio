/* Moved to core/assets in 3.0. This stub keeps pages cached before the update working. */
(function () {
	var me = document.currentScript;
	var s = document.createElement('script');
	s.src = me.src.replace('/assets/lux.js', '/core/assets/lux.js');
	document.head.appendChild(s);
})();
