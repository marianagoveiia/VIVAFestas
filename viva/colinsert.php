<?php
include('verifica_login.php');
include('connect.php');
if (isset($_POST['submit'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $master = $_POST['master'];

    // Regras de validação

    // Gravando no banco
    $sql = 'insert into colaborador(nome, email, master)
    values ("' . $nome . '","' . $email . '","' . $master . 
    '")';
    echo $sql;
    $result = mysqli_query($con, $sql);
    if ($result) {
        header('Location: colselect.php');
    } else {
        die(mysqli_error($con));
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
        crossorigin="anonymous"></script>
    <title>Experiência Viva</title>
</head>

<body style="background-color:  #4d000a;">

    <div>
        <h4 style="color: #00000063;">

            <?php
            echo 'Usuário: ' . $_SESSION['nome']
            ?>
        </h4>
    </div>

    <div class="container" style="background-color: rgba(0, 0, 0, 0.4); text-align:center;
    width:80rem;margin-top:10px;padding:10px;border-radius:10px;">





        <div class="row align-items-center">
            <div class="col">
                <img src="assets/img/logotransparente.png" alt="Logo" width="100">

            </div>

            <div class="col">
                <h1 style="color: white;">Incluir Usuário</h1>
            </div>

            <div class="col">
                <a href="logout.php">

                </a>
            </div>
        </div>

    </div>

    <div class="container" style="background-color: rgba(0, 0, 0, 0.4);
    width: 80rem; margin-top: 10px; padding: 10px; border-radius: 10px;">

        <form method="post">

            <div class="row row-cols-2 g-4">

                <!-- E-mail -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">
                        <label class="form-label mb-2" for="email" style="color:white; display:block;">
                            E-mail
                        </label>

                        <input type="email"
                            class="form-control"
                            name="email"
                            id="email"
                            style="width: 100%; border-radius: 10px;">
                    </div>
                </div>

                <!-- Administrador -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">
                        <label for="exampleFormControlSelect2" class="form-label mb-2"
                            style="color: white; display:block;">
                            Administrador
                        </label>

                        <select class="form-control"
                            id="exampleFormControlSelect2"
                            style="width: 100%; border-radius: 10px;">
                            <option>Escolha</option>
                            <option value="1">SIM</option>
                            <option value="2">NÃO</option>
                        </select>
                    </div>
                </div>

                <!-- Senha -->
                <div class="col">
                    <div style="width: 300px; margin: 0 auto;">
                        <label class="form-label mb-2" for="senha"
                            style="color:white; display:block;">
                            Senha
                        </label>

                        <input type="password"
                            class="form-control"
                            id="senha"
                            name="senha"
                            style="width: 100%; border-radius: 10px;">
                    </div>
                </div>

                <!-- Botões -->
                <div class="col d-flex align-items-end justify-content-center gap-3">


                    <button type="submit" class="btn primary"
                        style="background-color: #4d000a; color: white; border: none; width: 130px; border-radius: 10px;" name="submit">
                        Cadastrar
                    </button>


                    <a href="menu.php">
                        <button type="button" class="btn"
                            style="background-color: #4d000a; color: white; border: none; width: 130px; border-radius: 10px;">
                            Voltar
                        </button>
                    </a>

                </div>

            </div>


    </div>



    </form>
    </div>


</body>

</html>