<?php include('layouts/header.php'); ?>

<?php
// 1. Receber a data de nascimento do formulário
 $data_nascimento = $_POST['data_nascimento'];

// 2. Carregar o arquivo XML
 $signos = simplexml_load_file("signos.xml");

// 3. Preparar a data do usuário para comparação (formato MM-DD)
 $dataUsuarioFormatada = date("m-d", strtotime($data_nascimento));

 $signoEncontrado = null;
 $descricaoEncontrada = null;

// 4. Lógica para encontrar o signo
foreach ($signos->signo as $signo) {
    // Pega as datas de início e fim do XML
    $dataInicio = $signo->dataInicio;
    $dataFim = $signo->dataFim;

    // Converte as datas do XML (DD/MM) para o formato padrão (YYYY-MM-DD) para comparação
    // Usamos um ano bissexto (2000) para facilitar a comparação, o ano não importa.
    $dataInicioFormatada = date("m-d", strtotime(str_replace("/", "-", $dataInicio) . "-2000"));
    $dataFimFormatada = date("m-d", strtotime(str_replace("/", "-", $dataFim) . "-2000"));

    // Verifica se a data do usuário está no intervalo
    // O caso especial é Capricórnio, que atravessa o ano.
    if ($dataInicioFormatada > $dataFimFormatada) { // Ex: 22/12 a 20/01
        if ($dataUsuarioFormatada >= $dataInicioFormatada || $dataUsuarioFormatada <= $dataFimFormatada) {
            $signoEncontrado = $signo->signoNome;
            $descricaoEncontrada = $signo->descricao;
            break; // Para o loop assim que encontrar
        }
    } else { // Para todos os outros signos
        if ($dataUsuarioFormatada >= $dataInicioFormatada && $dataUsuarioFormatada <= $dataFimFormatada) {
            $signoEncontrado = $signo->signoNome;
            $descricaoEncontrada = $signo->descricao;
            break; // Para o loop assim que encontrar
        }
    }
}
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <?php if ($signoEncontrado): ?>
            <div class="card text-center">
                <div class="card-header bg-success text-white">
                    <h2>Seu Signo é: <?php echo $signoEncontrado; ?></h2>
                </div>
                <div class="card-body">
                    <p class="card-text"><?php echo $descricaoEncontrada; ?></p>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger" role="alert">
                Não foi possível determinar seu signo. Verifique a data inserida.
            </div>
        <?php endif; ?>
        
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-secondary">Voltar</a>
        </div>
    </div>
</div>

</main>
</body>
</html>