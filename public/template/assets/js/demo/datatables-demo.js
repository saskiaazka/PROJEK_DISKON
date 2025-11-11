/*
 datatables-demo.js
 Modernized: do NOT auto-initialize on load. Instead expose a safe init helper
 so pages explicitly initialize the table they need. This avoids accidental
 re-initialization and gives pages full control over options.

 Usage from a page (example):
 <script>
   $(function(){
     if (window.initDataTable) {
       window.initDataTable('#dataTable', { pageLength: 10 });
     }
   });
 </script>
*/
(function (window, $) {
  'use strict';

  // Expose a helper that safely initializes a DataTable if it's not already.
  window.initDataTable = function (selector, options) {
    if (!window.jQuery || !$.fn || !$.fn.DataTable) return null;
    options = options || {};
    if (!$.fn.DataTable.isDataTable(selector)) {
      return $(selector).DataTable(options);
    }
    return $(selector).DataTable();
  };

})(window, window.jQuery);
