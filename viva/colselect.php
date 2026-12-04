<?php
include('verifica_login.php');
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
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

    <div class="container"
        style="background-color: rgba(0, 0, 0, 0.4); text-align:center;
    width:80rem;margin-top:10px;padding:10px;border-radius:10px;">





        <div class="row align-items-center">
            <div class="col">
                <img src="assets/img/logotransparente.png"
                    alt="Logo"
                    width="100">

            </div>

            <div class="col">
                <h1 style="color: white;">Colaborador</h1>
            </div>

            <div class="col">
                <a href="logout.php">

                </a>
            </div>
        </div>

    </div>

    <div class="container"
        style="background-color: rgba(0, 0, 0, 0.4);
    width: 80rem; margin-top: 10px; padding: 10px; border-radius: 10px;">

        <div class="row align-items-center">

            <div class="col">
                <label class="form-label" style="color: white;text-align:center">
                    Pesquisa Parcial
                    <input class="form-control combobox-input"
                        id="pesquisa" placeholder="Pesquisar">
                </label>
            </div>

            <div class="col d-flex justify-content-center align-items-center">
                <a href="local.html">
                    <button class="btn" style="background-color: #4d000a; color: white; border: none;width: 200px;">
                        Consultar
                    </button>
                </a>
            </div>

            <div class="col d-flex justify-content-center align-items-center">
                <a href="colselect.php">
                    <button class="btn" style="background-color: #4d000a; color: white; border: none;width: 200px;">
                        Limpar
                    </button>
                </a>
            </div>

            <div class="col d-flex justify-content-center align-items-center">
                <a href="participante.html">
                    <button class="btn" style="background-color: #4d000a; color: white; border: none;width: 200px;">
                        Incluir
                    </button>
                </a>
            </div>

            <div class="col d-flex justify-content-center align-items-center">
                <a href="menu.php">
                    <button class="btn" style="background-color: #4d000a; color: white; border: none;width: 200px;">
                        Sair 
                    </button>
                </a>
            </div>

        </div>
    </div>





    <div class="container"
        style="background-color: rgba(0, 0, 0, 0.4); text-align:center;
    width:80rem;margin-top:20px;padding:20px;border-radius:15px;">

        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">First</th>
                    <th scope="col">Last</th>
                    <th scope="col">Handle</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row">1</th>
                    <td>Mark</td>
                    <td>Otto</td>
                    <td>@mdo</td>
                </tr>
                <tr>
                    <th scope="row">2</th>
                    <td>Jacob</td>
                    <td>Thornton</td>
                    <td>@fat</td>
                </tr>
                <tr>
                    <th scope="row">3</th>
                    <td>John</td>
                    <td>Doe</td>
                    <td>@social</td>
                </tr>
            </tbody>
        </table>


    </div>


</body>

</html>