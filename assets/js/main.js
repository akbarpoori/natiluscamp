(function(){
  'use strict';
  var navToggle=document.querySelector('.nc-nav-toggle');
  var nav=document.querySelector('.nc-primary-nav');
  if(navToggle&&nav){
    navToggle.addEventListener('click',function(){
      var open=nav.classList.toggle('is-open');
      navToggle.setAttribute('aria-expanded',open?'true':'false');
    });
  }

  document.querySelectorAll('.nc-entry-content > table, .nc-entry-content table').forEach(function(table){
    if(table.parentElement&&table.parentElement.classList.contains('nc-table-wrap'))return;
    var wrap=document.createElement('div');
    wrap.className='nc-table-wrap';
    table.parentNode.insertBefore(wrap,table);
    wrap.appendChild(table);
  });

  var searchToggle=document.querySelector('.nc-search-toggle');
  var search=document.getElementById('nc-header-search');
  if(searchToggle&&search){
    searchToggle.addEventListener('click',function(){
      var open=search.hasAttribute('hidden');
      if(open){search.removeAttribute('hidden')}else{search.setAttribute('hidden','hidden')}
      searchToggle.setAttribute('aria-expanded',open?'true':'false');
      if(open){var field=search.querySelector('input[type="search"]');if(field){field.focus()}}
    });
  }
})();
