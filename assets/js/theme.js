(function(){'use strict';
var navToggle=document.querySelector('.pm-nav-toggle'),navMobile=document.querySelector('.pm-nav-mobile');
if(navToggle&&navMobile){navToggle.addEventListener('click',function(){var o=navMobile.classList.toggle('is-open');navToggle.setAttribute('aria-expanded',o);});}
document.addEventListener('click',function(e){var btn=e.target.closest('.pm-btn-copy, .pm-btn-copy-lg');if(!btn)return;e.preventDefault();
var text='',block=btn.closest('.pm-prompt-content-block');
if(block){var pre=block.querySelector('.pm-prompt-text');if(pre)text=pre.textContent.trim();}
else{text=btn.getAttribute('data-prompt-content')||'';}
if(!text)return;
if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(text).then(function(){sc(btn);}).catch(function(){fc(text,btn);});}
else{fc(text,btn);}});
function fc(text,btn){var ta=document.createElement('textarea');ta.value=text;ta.style.position='fixed';ta.style.opacity='0';document.body.appendChild(ta);ta.select();try{document.execCommand('copy');}catch(e){}document.body.removeChild(ta);sc(btn);}
function sc(btn){var orig=btn.innerHTML;btn.classList.add('is-copied');btn.innerHTML='<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> '+(pixelmoodData&&pixelmoodData.copied||'Copied!');setTimeout(function(){btn.classList.remove('is-copied');btn.innerHTML=orig;},2000);}
document.querySelectorAll('.pm-search-form').forEach(function(form){var input=form.querySelector('.pm-search-input'),box=form.parentElement.querySelector('.pm-search-suggestions'),clearBtn=form.querySelector('.pm-search-clear');if(!input||!box)return;
var timer;input.addEventListener('input',function(){clearTimeout(timer);var q=input.value.trim();if(q.length<2){box.classList.remove('is-visible');box.innerHTML='';return;}timer=setTimeout(function(){fs(q,box);},250);});
input.addEventListener('focus',function(){if(box.children.length>0)box.classList.add('is-visible');});
document.addEventListener('click',function(e){if(!form.parentElement.contains(e.target))box.classList.remove('is-visible');});
if(clearBtn){clearBtn.addEventListener('click',function(){input.value='';box.classList.remove('is-visible');box.innerHTML='';input.focus();});}});
function fs(q,box){if(!pixelmoodData||!pixelmoodData.ajaxUrl)return;var x=new XMLHttpRequest();x.open('GET',pixelmoodData.ajaxUrl+'?action=pixelmood_search&q='+encodeURIComponent(q)+'&nonce='+pixelmoodData.nonce);x.onload=function(){if(x.status===200){try{var d=JSON.parse(x.responseText);rs(d,box);}catch(e){box.classList.remove('is-visible');}}};x.onerror=function(){box.classList.remove('is-visible');};x.send();}
function rs(items,box){if(!items||items.length===0){box.classList.remove('is-visible');box.innerHTML='';return;}var h='';items.forEach(function(i){h+='<button type="button" class="pm-search-suggestion" data-url="'+i.url+'"><span class="pm-search-suggestion-badge">'+eh(i.prompt_id)+'</span><span>'+eh(i.title)+'</span></button>';});box.innerHTML=h;box.classList.add('is-visible');box.querySelectorAll('.pm-search-suggestion').forEach(function(s){s.addEventListener('click',function(){window.location.href=s.getAttribute('data-url');});});}
function eh(t){var d=document.createElement('div');d.appendChild(document.createTextNode(t));return d.innerHTML;}
})();
// Single page copy button handler
document.addEventListener('click',function(e){var btn=e.target.closest('.pm-copy-btn');if(!btn)return;e.preventDefault();var text=btn.getAttribute('data-copy')||'';if(!text)return;if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(text).then(function(){btn.classList.add('copied');var orig=btn.innerHTML;btn.innerHTML='<svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Copied!';setTimeout(function(){btn.innerHTML=orig;btn.classList.remove('copied');},2000);});}else{var ta=document.createElement('textarea');ta.value=text;document.body.appendChild(ta);ta.select();document.execCommand('copy');document.body.removeChild(ta);btn.classList.add('copied');setTimeout(function(){btn.classList.remove('copied');},2000);}});
