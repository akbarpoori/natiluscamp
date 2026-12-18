(function(){
  'use strict';
  var menuToggle=document.querySelector('.nc-menu-toggle');
  var mobilePanel=document.getElementById('nc-mobile-panel');
  if(menuToggle&&mobilePanel){
    menuToggle.addEventListener('click',function(){
      var open=mobilePanel.hasAttribute('hidden');
      if(open){mobilePanel.removeAttribute('hidden')}else{mobilePanel.setAttribute('hidden','hidden')}
      menuToggle.setAttribute('aria-expanded',open?'true':'false');
    });
  }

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

  document.querySelectorAll('.nc-entry-content table').forEach(function(table){
    if(table.parentElement&&table.parentElement.classList.contains('nc-table-wrap'))return;
    var wrap=document.createElement('div');
    wrap.className='nc-table-wrap';
    table.parentNode.insertBefore(wrap,table);
    wrap.appendChild(table);
  });


  document.querySelectorAll('[data-copy-link]').forEach(function(button){
    button.addEventListener('click',function(){
      var url=button.getAttribute('data-copy-link');
      var done=function(){button.classList.add('is-copied');button.textContent='لینک کپی شد';setTimeout(function(){button.classList.remove('is-copied');button.textContent='کپی لینک'},1800)};
      if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(url).then(done).catch(done)}else{
        var input=document.createElement('input');input.value=url;document.body.appendChild(input);input.select();try{document.execCommand('copy')}catch(e){}input.remove();done();
      }
    });
  });

  document.querySelectorAll('.nc-editor-picks').forEach(function(section){
    var scroller=section.querySelector('.nc-picks-scroller');
    if(!scroller)return;
    section.querySelectorAll('[data-scroll]').forEach(function(button){
      button.addEventListener('click',function(){
        var dir=button.getAttribute('data-scroll')==='next'?-1:1;
        scroller.scrollBy({left:dir*Math.min(620,scroller.clientWidth*.85),behavior:'smooth'});
      });
    });
  });

  var progress=document.querySelector('.nc-reading-progress span');
  var content=document.querySelector('.nc-entry-content');
  var backTop=document.querySelector('.nc-backtotop');
  if(progress||backTop){
    var updateScrollUi=function(){
      if(progress&&content){
        var start=content.getBoundingClientRect().top+window.scrollY;
        var total=Math.max(1,content.offsetHeight-window.innerHeight*.45);
        var percent=Math.max(0,Math.min(100,((window.scrollY-start)/total)*100));
        progress.style.width=percent+'%';
      }
      if(backTop){backTop.classList.toggle('is-visible',window.scrollY>650)}
    };
    window.addEventListener('scroll',updateScrollUi,{passive:true});
    window.addEventListener('resize',updateScrollUi);
    updateScrollUi();
  }
  if(backTop){backTop.addEventListener('click',function(){window.scrollTo({top:0,behavior:'smooth'})})}

})();
