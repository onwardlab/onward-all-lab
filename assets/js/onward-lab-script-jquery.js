/**
 * jQuery script for Onward Lab
 */
(function(window, document, settings){
  jQuery(function($){
    try {
      var sel = settings.selector || '.my-button';
      var evt = settings.event || 'click';
      var msg = settings.message || 'Button clicked!';
      $(document).off(evt, sel).on(evt, sel, function(){
        alert(msg);
      });
    } catch(e) { /* fail silently */ }
  });
})(window, document, window.OnwardLabSettings || {});

