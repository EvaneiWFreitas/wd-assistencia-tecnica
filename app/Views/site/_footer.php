<section class="cta-band" id="contato">
  <div class="container">
    <div class="cta-row">
      <div>
        <h2>Pronto para consertar seu equipamento?</h2>
        <p>Fale com a <?= e($nomeEmpresa) ?> e receba atendimento técnico de confiança.</p>
      </div>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a class="btn btn-light" href="<?= e($waLink) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> Chamar no WhatsApp</a>
        <a class="btn btn-outline" style="border-color:rgba(255,255,255,.5);color:#fff;background:transparent" href="<?= url('site') ?>#solicitar"><i class="fa-solid fa-calendar-check"></i> Solicitar atendimento</a>
      </div>
    </div>
  </div>
</section>

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="brand">
          <?php if (!empty($logoMenu)): ?>
            <img src="<?= url('public/' . e($logoMenu)) ?>" alt="<?= e($nomeEmpresa) ?>" class="brand-logo">
          <?php else: ?>
            <span class="brand-mark"><i class="fa-solid fa-screwdriver-wrench"></i></span>
          <?php endif; ?>
          <span><?= e($nomeEmpresa) ?><small>Assistência Técnica</small></span>
        </div>
        <p>Assistência técnica especializada em eletrônicos, com diagnóstico honesto, reparo de qualidade e atendimento próximo ao cliente.</p>
      </div>
      <div>
        <h4>Navegação</h4>
        <ul>
          <li><a href="#topo" data-scroll-top><i class="fa-solid fa-arrow-up" style="margin-right:6px;font-size:12px"></i>Voltar ao início</a></li>
          <li><a href="#servicos">Serviços</a></li>
          <li><a href="#como-funciona">Como funciona</a></li>
          <li><a href="#solicitar">Solicitar atendimento</a></li>
          <li><a href="#acompanhar">Acompanhar OS</a></li>
          <li><a href="<?= url(\App\Core\Auth::check() ? 'dashboard' : 'login') ?>">Área Administrativa</a></li>
        </ul>
      </div>
      <div>
        <h4>Serviços</h4>
        <ul>
          <li><a href="#solicitar">Conserto de TVs</a></li>
          <li><a href="#solicitar">Smart TVs</a></li>
          <li><a href="#solicitar">Placas e fontes</a></li>
          <li><a href="#solicitar">Diagnóstico técnico</a></li>
        </ul>
      </div>
      <div>
        <h4>Contato</h4>
        <ul class="footer-contact">
          <?php if ($tel): ?><li><i class="fa-solid fa-phone"></i><a href="<?= e($waLink) ?>" target="_blank" rel="noopener"><?= e($tel) ?></a></li><?php endif; ?>
<?php if (!empty($empresa['email'])): ?><li><i class="fa-solid fa-envelope"></i><a href="mailto:<?= e($empresa['email']) ?>"><?= e($empresa['email']) ?></a></li>
          <li><a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($enderecoCompleto ?? '') ?>" target="_blank" rel="noopener"><i class="fa-solid fa-map-location-dot"></i> Ver no Google Maps</a></li><?php endif; ?>
          <?php if ($enderecoCompleto): ?><li><i class="fa-solid fa-location-dot"></i><span><?= e($enderecoCompleto) ?></span></li><?php endif; ?>
          <li><i class="fa-regular fa-clock"></i><span><?= e($empresa['horario'] ?? '') ?></span></li>
        </ul>
</div>
</div>
<div class="footer-bottom">
      <span><a href="<?= url(\App\Core\Auth::check() ? 'dashboard' : 'login') ?>"><i class="fa-solid fa-lock"></i> Área Administrativa</a> · &copy; <?= date('Y') ?> <?= e($nomeEmpresa) ?>. Todos os direitos reservados.</span>
      <span class="footer-bottom-right">
        <span>Atendimento profissional para seus eletrônicos.</span>
        <a href="#topo" class="footer-top-link" data-scroll-top><i class="fa-solid fa-arrow-up"></i> Voltar ao início</a>
      </span>
    </div>
  </div>
</footer>

<a class="wa-float" href="<?= e($waLink) ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>

<script>
(function(){
  var toggle = document.getElementById('mobileToggle');
  var nav = document.getElementById('mainNav');
  if (toggle && nav) {
    toggle.addEventListener('click', function(){ nav.classList.toggle('open'); });
    nav.querySelectorAll('.nav-links a').forEach(function(a){ a.addEventListener('click', function(){ nav.classList.remove('open'); }); });
  }
  document.querySelectorAll('.faq-q').forEach(function(btn){
    btn.addEventListener('click', function(){
      var item = btn.closest('.faq-item');
      var wasOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item').forEach(function(i){ i.classList.remove('open'); });
      if (!wasOpen) item.classList.add('open');
    });
  });
  // CEP autofill
  var cep = document.querySelector('[data-cep]');
  if (cep) {
    cep.addEventListener('blur', function(){
      var v = cep.value.replace(/\D/g,'');
      if (v.length !== 8) return;
      fetch('https://viacep.com.br/ws/' + v + '/json/').then(function(r){return r.json()}).then(function(d){
        if (d.erro) return;
        var set = function(id,val){ var el=document.getElementById(id); if(el && !el.value) el.value=val||''; };
        set('endereco', d.logradouro); set('bairro', d.bairro); set('cidade', d.localidade); set('estado', d.uf);
      }).catch(function(){});
    });
  }
  // smooth scroll to top from footer
  document.querySelectorAll('[data-scroll-top]').forEach(function(el){
    el.addEventListener('click', function(e){
      e.preventDefault();
      window.scrollTo({top: 0, behavior: 'smooth'});
    });
  });

  // smooth anchor offset for sticky header
  document.querySelectorAll('a[href^="#"]').forEach(function(a){
    if (a.hasAttribute('data-scroll-top')) return;
    a.addEventListener('click', function(e){
      var id = a.getAttribute('href');
      if (!id || id === '#') return;
      var el = document.querySelector(id);
      if (!el) return;
      e.preventDefault();
      var top = el.getBoundingClientRect().top + window.scrollY - 90;
      window.scrollTo({top: top, behavior: 'smooth'});
    });
  });

  // hero background slider
  var slides = Array.prototype.slice.call(document.querySelectorAll('.hero-bg-slide'));
  var dots = Array.prototype.slice.call(document.querySelectorAll('.hero-dot'));
  var current = 0;
  var timer = null;
  function goSlide(n){
    if (!slides.length) return;
    current = (n + slides.length) % slides.length;
    slides.forEach(function(s,i){ s.classList.toggle('active', i === current); });
    dots.forEach(function(d,i){ d.classList.toggle('active', i === current); });
  }
  function startSlider(){
    if (slides.length <= 1) return;
    timer = setInterval(function(){ goSlide(current + 1); }, 5000);
  }
  dots.forEach(function(d){ d.addEventListener('click', function(){ goSlide(parseInt(d.dataset.slide,10)||0); if(timer){clearInterval(timer); startSlider();} }); });
  startSlider();
})();
</script>




