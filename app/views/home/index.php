<h2>Home View</h2>
<h1>Bem-vindo à Home</h1>
<p>Conteúdo da página inicial.</p>

<p>O meu nome é: <?php echo $viewData['nome_user']; ?></p>

<p>Minha idade é: <?php echo $viewData['idade']; ?></p>

<h2>OU sem $viewData</h2>
<p>O meu nome é: <?php echo $nome_user; ?></p>

<p>Minha idade é: <?php echo $idade; ?></p>


<h2>OU simplificado:</h2>
<p>O meu nome é: <?= $nome_user; ?></p>

<p>Minha idade é: <?= $idade; ?></p>