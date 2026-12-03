$(function(){
  $('#burger,#overlay').on('click',function(){$('#sidebar').toggleClass('open');$('#overlay').toggleClass('show');});
  window.toast=function(m){var t=$('<div class="toast-x"/>').text(m);$('#toasts').append(t);setTimeout(function(){t.fadeOut(300,function(){t.remove()})},2800);};
  $('#q').on('input',function(){var v=this.value.toLowerCase();$('#dt tbody tr').each(function(){$(this).toggle($(this).text().toLowerCase().indexOf(v)>-1)});});
  $('#fs').on('change',function(){var v=this.value;$('#dt tbody tr').each(function(){$(this).toggle(!v||$(this).find('.st').text()===v)});});
  $(document).on('click','.act',function(){
    var td=$(this).closest('tr').find('.stc'),ok=$(this).data('a')==='ok';
    td.html('<span class="st st-'+(ok?'ok':'bad')+'">'+(ok?'Approved':'Rejected')+'</span>');
    $(this).parent().text('Done');toast(ok?'Fund request approved':'Fund request rejected');
  });
  $('#loadForm').on('submit',function(e){e.preventDefault();var a=parseInt($('#lwAmt').val(),10);
    if(!a||a<100){toast('Minimum amount ₹100 daaliye');return;}
    bootstrap.Modal.getInstance(document.getElementById('loadModal')).hide();toast('Fund request of ₹'+a.toLocaleString('en-IN')+' submit ho gayi');this.reset();});
  $('#profForm').on('submit',function(e){e.preventDefault();toast('Profile updated');});
  $('.qa').on('click',function(e){e.preventDefault();toast($(this).data('n')+' service jaldi live hogi');});
});
$(function(){
  var mini=function(){return $('html').hasClass('sb-mini')&&window.innerWidth>=992;};
  // accordion (expanded sidebar)
  $('.has-sub').on('click',function(e){e.preventDefault(); if(mini())return;
    var $a=$(this),open=!$a.hasClass('open');
    $('.has-sub.open').not($a).removeClass('open').find('.pm i').attr('class','bi bi-plus').end().next('.submenu').slideUp(200);
    $a.toggleClass('open',open).find('.pm i').attr('class','bi '+(open?'bi-dash':'bi-plus'));
    $a.next('.submenu').slideToggle(200);
  });
  // collapse / expand (left-right icon)
  $('#collapseBtn').on('click',function(){
    var m=$('html').toggleClass('sb-mini').hasClass('sb-mini');
    $('.submenu').removeClass('fly').css({top:'',left:''});
    try{localStorage.setItem('sbMini',m?'1':'0')}catch(e){}
  });
  // flyout submenus in mini mode
  $('.grp').on('mouseenter',function(){ if(!mini())return;
    var r=$(this).children('.has-sub')[0].getBoundingClientRect();
    $(this).children('.submenu').addClass('fly').css({top:r.top,left:r.right+10});
  }).on('mouseleave',function(){ $(this).children('.submenu').removeClass('fly').css({top:'',left:''}); });
  // tooltips in mini mode
  var $tip=$('<div id="tip"/>').appendTo('body');
  $('.nav-scroll > a').on('mouseenter',function(){ if(!mini())return;
    var r=this.getBoundingClientRect();
    $tip.text($(this).find('.t').text()).css({display:'block',top:r.top+r.height/2,left:r.right+12});
  }).on('mouseleave',function(){$tip.hide();});
  // count-up on dashboard numbers (one-time, on load)
  if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
    $('.stat strong,.svc .amt').each(function(){
      var m=$(this).text().trim().match(/^(\D*)([\d,]+)(\D*)$/); if(!m)return;
      var end=parseInt(m[2].replace(/,/g,''),10),el=this,t0=null;
      (function f(ts){t0=t0||ts;var p=Math.min((ts-t0)/900,1),e=1-Math.pow(1-p,3);
        el.textContent=m[1]+Math.round(end*e).toLocaleString('en-IN')+m[3]; if(p<1)requestAnimationFrame(f);})(performance.now());
    });
  }
});
