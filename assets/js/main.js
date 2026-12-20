(function(){
  'use strict';

  var root=document.documentElement;
  var themeToggle=document.querySelector('.nc-theme-toggle');
  var syncThemeButton=function(){
    if(themeToggle){themeToggle.setAttribute('aria-pressed',root.getAttribute('data-nc-theme')==='dark'?'true':'false')}
  };
  if(themeToggle){
    themeToggle.addEventListener('click',function(){
      var next=root.getAttribute('data-nc-theme')==='dark'?'light':'dark';
      root.setAttribute('data-nc-theme',next);
      try{localStorage.setItem('nc-theme',next)}catch(e){}
      syncThemeButton();
    });
    syncThemeButton();
  }

  document.querySelectorAll('.jkd-accordion').forEach(function(accordion){
    accordion.classList.add('nc-accordion-ready');
    var items=Array.prototype.slice.call(accordion.querySelectorAll(':scope > .accordion-item'));
    items.forEach(function(item,index){
      var trigger=item.querySelector('.open-link');
      var panel=item.querySelector('.accordion-content');
      if(!trigger||!panel)return;
      var panelId=panel.id||'nc-faq-panel-'+index+'-'+Math.random().toString(36).slice(2,7);
      panel.id=panelId;
      trigger.setAttribute('role','button');
      trigger.setAttribute('tabindex','0');
      trigger.setAttribute('aria-controls',panelId);
      var setOpen=function(open){
        item.classList.toggle('is-open',open);
        trigger.setAttribute('aria-expanded',open?'true':'false');
        panel.hidden=!open;
      };
      setOpen(index===0);
      var toggle=function(){
        var willOpen=panel.hidden;
        items.forEach(function(other){
          var otherPanel=other.querySelector('.accordion-content');
          var otherTrigger=other.querySelector('.open-link');
          if(otherPanel&&otherTrigger){other.classList.remove('is-open');otherTrigger.setAttribute('aria-expanded','false');otherPanel.hidden=true}
        });
        setOpen(willOpen);
      };
      trigger.addEventListener('click',toggle);
      trigger.addEventListener('keydown',function(event){if(event.key==='Enter'||event.key===' '){event.preventDefault();toggle()}});
    });
  });

  var menuToggle=document.querySelector('.nc-menu-toggle');
  var mobilePanel=document.getElementById('nc-mobile-panel');
  if(menuToggle&&mobilePanel){
    menuToggle.addEventListener('click',function(){
      var open=mobilePanel.hasAttribute('hidden');
      if(open){mobilePanel.removeAttribute('hidden')}else{mobilePanel.setAttribute('hidden','hidden')}
      menuToggle.setAttribute('aria-expanded',open?'true':'false');
    });
  }

  document.querySelectorAll('.nc-mobile-menu .menu-item-has-children').forEach(function(item,index){
    var submenu=null;
    Array.prototype.slice.call(item.children).forEach(function(child){
      if(child.classList&&child.classList.contains('sub-menu')){submenu=child}
    });
    if(!submenu||item.querySelector(':scope > .nc-submenu-toggle'))return;
    var submenuId='nc-mobile-submenu-'+index;
    submenu.id=submenuId;
    submenu.hidden=true;
    var toggle=document.createElement('button');
    toggle.type='button';
    toggle.className='nc-submenu-toggle';
    toggle.setAttribute('aria-expanded','false');
    toggle.setAttribute('aria-controls',submenuId);
    toggle.setAttribute('aria-label','باز کردن زیرمنو');
    toggle.innerHTML='<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M12 15.8 5.7 9.5l1.4-1.4 4.9 4.9 4.9-4.9 1.4 1.4Z"/></svg>';
    item.insertBefore(toggle,submenu);
    toggle.addEventListener('click',function(){
      var open=submenu.hidden;
      submenu.hidden=!open;
      toggle.setAttribute('aria-expanded',open?'true':'false');
      toggle.setAttribute('aria-label',open?'بستن زیرمنو':'باز کردن زیرمنو');
      item.classList.toggle('is-submenu-open',open);
    });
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
        scroller.scrollBy({left:dir*scroller.clientWidth,behavior:'smooth'});
      });
    });
  });

  var reelsArchive=document.querySelector('[data-nc-reels-archive]');
  if(reelsArchive){
    var reelViewer=reelsArchive.querySelector('.nc-reel-viewer');
    var reelButtons=Array.prototype.slice.call(reelsArchive.querySelectorAll('.nc-reel-open[data-video]'));
    if(reelViewer&&reelButtons.length){
      var reelVideo=reelViewer.querySelector('.nc-reel-viewer-video');
      var reelTitle=reelViewer.querySelector('.nc-reel-viewer-title');
      var reelDescription=reelViewer.querySelector('.nc-reel-viewer-description');
      var reelDate=reelViewer.querySelector('.nc-reel-viewer-date');
      var currentReel=0;
      var reelHash=function(index){return '#reel-'+index};
      var fillReel=function(index){
        currentReel=(index+reelButtons.length)%reelButtons.length;
        var card=reelButtons[currentReel];
        reelVideo.setAttribute('src',card.getAttribute('data-video'));
        reelTitle.textContent=card.getAttribute('data-title')||'ریل ناتیلوس';
        var description=card.getAttribute('data-description')||'';
        reelDescription.textContent=description||'توضیحات این ریل هنوز ثبت نشده است؛ می‌توانید ویدئو را تماشا کنید یا برای دیدن بقیه ریل‌ها به آرشیو برگردید.';
        reelDate.textContent=card.getAttribute('data-date')||'';
      };
      var openReel=function(index,updateUrl){
        fillReel(index);
        reelViewer.hidden=false;
        document.body.classList.add('nc-reel-viewer-open');
        reelVideo.load();
        var playPromise=reelVideo.play();
        if(playPromise&&playPromise.catch){playPromise.catch(function(){})}
        if(updateUrl!==false&&window.history&&history.pushState){history.pushState({ncReel:currentReel},'',reelHash(currentReel))}
      };
      var closeReel=function(){
        reelVideo.pause();
        reelVideo.removeAttribute('src');
        reelVideo.load();
        reelViewer.hidden=true;
        document.body.classList.remove('nc-reel-viewer-open');
        if(window.history&&history.replaceState){history.replaceState(null,'',window.location.pathname+window.location.search)}
      };
      reelButtons.forEach(function(card){
        card.addEventListener('click',function(){openReel(parseInt(card.getAttribute('data-reel-index'),10)||0,true)});
      });
      reelViewer.querySelectorAll('[data-reel-close]').forEach(function(closeButton){closeButton.addEventListener('click',closeReel)});
      var prev=reelViewer.querySelector('[data-reel-prev]');
      var next=reelViewer.querySelector('[data-reel-next]');
      if(prev){prev.addEventListener('click',function(){fillReel(currentReel-1);reelVideo.load();var p=reelVideo.play();if(p&&p.catch){p.catch(function(){})};if(window.history&&history.replaceState){history.replaceState(null,'',reelHash(currentReel))}})}
      if(next){next.addEventListener('click',function(){fillReel(currentReel+1);reelVideo.load();var p=reelVideo.play();if(p&&p.catch){p.catch(function(){})};if(window.history&&history.replaceState){history.replaceState(null,'',reelHash(currentReel))}})}
      document.addEventListener('keydown',function(event){
        if(reelViewer.hidden)return;
        if(event.key==='Escape'){closeReel()}
        if(event.key==='ArrowRight'&&next){next.click()}
        if(event.key==='ArrowLeft'&&prev){prev.click()}
      });
      window.addEventListener('popstate',function(){
        var match=window.location.hash.match(/^#reel-(\d+)$/);
        if(match&&reelButtons[parseInt(match[1],10)]){openReel(parseInt(match[1],10),false)}else if(!reelViewer.hidden){closeReel()}
      });
      var initialMatch=window.location.hash.match(/^#reel-(\d+)$/);
      if(initialMatch&&reelButtons[parseInt(initialMatch[1],10)]){openReel(parseInt(initialMatch[1],10),false)}
    }
  }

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
