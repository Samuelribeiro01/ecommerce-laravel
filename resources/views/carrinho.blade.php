<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Carrinho | NovaShop</title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <script defer src="assets/js/script.js"></script>
</head>
<body>
  <header class="topbar">
    <div class="container nav">
      <a class="brand" href="index.html"><span class="brand-badge">N</span><span>NovaShop</span></a>
      <nav class="nav-links">
        <a href="catalogo.html">Catalogo</a>
        <a href="produto.html">Produto</a>
        <a href="carrinho.html">Carrinho</a>
        <a href="checkout.html">Checkout</a>
        <a href="contato.html">Contato</a>
      </nav>
    </div>
  </header>

  <main class="page-hero">
    <div class="container cart-grid">
      <section class="page-panel">
        <h2>Seu carrinho</h2>
        <div class="list">
          <div class="line-item">
            <img src="assets/img/product1.svg" alt="">
            <div>
              <strong>Tenis Urban Edition</strong>
              <p class="small">Cor branco • Tamanho 40</p>
              <div class="price" data-price="289.9"></div>
            </div>
          </div>
          <div class="line-item">
            <img src="assets/img/product4.svg" alt="">
            <div>
              <strong>Headphone Air</strong>
              <p class="small">Preto fosco • Bluetooth 5.3</p>
              <div class="price" data-price="519.9"></div>
            </div>
          </div>
        </div>
      </section>

      <aside class="summary">
        <h3>Resumo do pedido</h3>
        <div class="summary-row"><span>Subtotal</span><strong>R$ 809,80</strong></div>
        <div class="summary-row"><span>Frete</span><strong>Gratis</strong></div>
        <div class="summary-row"><span>Desconto</span><strong>R$ 40,00</strong></div>
        <div class="summary-row"><span>Total</span><strong>R$ 769,80</strong></div>
        <div class="cta-row">
          <a class="btn btn-primary" href="checkout.html">Continuar</a>
          <a class="btn btn-light" href="catalogo.html">Adicionar mais</a>
        </div>
      </aside>
    </div>
  </main>
</body>
</html>
