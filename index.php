<?php include('layouts/header.php'); ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Informe sua data de nascimento</h5>
                <form id="signo-form" method="POST" action="show_zodiac_sign.php">
                    <div class="mb-3">
                        <label for="data_nascimento" class="form-label">Data de Nascimento:</label>
                        <input type="date" class="form-control" id="data_nascimento" name="data_nascimento" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Consultar Signo</button>
                </form>
            </div>
        </div>
    </div>
</div>

</main>
</body>
</html>