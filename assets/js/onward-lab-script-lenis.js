/**
 * Lenis script for Onward Lab
 */
(function(window, document, settings){
  try {
    var sel = settings.selector || '.my-button';
    var evt = settings.event || 'click';
    var msg = settings.message || 'Button clicked!';
    document.querySelectorAll(sel).forEach(function(el){
      el.removeEventListener(evt, el.__onwardLabHandler || function(){}); // best effort cleanup
      var handler = function(){ alert(msg); };
      el.addEventListener(evt, handler);
      el.__onwardLabHandler = handler;
    });
  } catch(e) { /* fail silently */ }
})(window, document, window.OnwardLabSettings || {});

