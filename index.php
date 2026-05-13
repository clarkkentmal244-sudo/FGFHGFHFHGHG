<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Checker de Full</title>
    <link rel="shortcut icon" href="img/icon.jpg">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.5.0/css/all.css">
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,600,700,800" rel="stylesheet">
    <link href="assets/stylee209e209.css?v=1.0.0" rel="stylesheet">
    <style>
      :root {
        --glass-bg: rgba(255, 255, 255, 0.06);
        --glass-border: rgba(255, 255, 255, 0.18);
        --glass-highlight: rgba(255, 255, 255, 0.35);
        --accent-a: #7c3aed;
        --accent-b: #06b6d4;
        --accent-c: #f472b6;
        --text-main: rgba(248, 250, 252, 0.95);
        --text-muted: rgba(226, 232, 240, 0.65);
      }
      body.checker-aurora {
        margin: 0; min-height: 100vh;
        font-family: "Poppins", sans-serif;
        color: var(--text-main); background: #030712;
        overflow-x: hidden;
      }
      .aurora-bg {
        position: fixed; inset: 0; z-index: 0;
        background: radial-gradient(ellipse 120% 80% at 20% 20%, rgba(124, 58, 237, 0.45), transparent 50%),
                    radial-gradient(ellipse 100% 70% at 80% 30%, rgba(6, 182, 212, 0.35), transparent 45%),
                    linear-gradient(180deg, #020617 0%, #0f172a 50%, #020617 100%);
      }
      .checker-wrap { position: relative; z-index: 1; max-width: 1200px; margin: auto; padding: 2rem 1rem; }
      .card {
        background: var(--glass-bg); backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border); border-radius: 1.25rem;
        margin-bottom: 1.25rem;
      }
      .hero-title {
        font-weight: 700; background: linear-gradient(105deg, #e0e7ff, #f0abfc);
        -webkit-background-clip: text; color: transparent;
      }
      .form-control {
        background: rgba(15, 23, 42, 0.5) !important;
        border: 1px solid rgba(255, 255, 255, 0.12) !important;
        color: #fff !important; border-radius: 0.85rem !important;
        min-height: 150px; width: 100%;
      }
      #lista_aprovadas, #lista_reprovadas {
        max-height: 280px; overflow-y: auto; padding: 10px;
        background: rgba(0,0,0,0.2); border-radius: 8px;
      }
      .btn-play { background: linear-gradient(135deg, #059669, #10b981) !important; width: 48%; float: left; }
      .btn-stop { background: linear-gradient(135deg, #be123c, #f43f5e) !important; width: 48%; float: right; }
    </style>
</head>
<body class="checker-aurora">
    <div class="aurora-bg"></div>
    <div class="checker-wrap">
      <div class="row">
        <div class="col-md-8">
          <div class="card">
            <div class="card-body text-center" style="padding: 20px;">
              <h4 class="title mb-2 hero-title">Checker de Full (ZeroAuth)</h4>
              <textarea id="lista" class="form-control text-center mb-3" placeholder="Insira Sua Lista (Ex: email|senha)"></textarea>
              <button class="btn btn-success btn-play text-white"><i class="fa fa-play"></i> INICIAR</button>
              <button class="btn btn-danger btn-stop text-white" disabled><i class="fa fa-stop"></i> PARAR</button>
              <div style="clear:both"></div>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card">
            <div class="card-body" style="padding: 20px;">
              <h5 class="title">Aprovadas: <span class="badge badge-success float-right aprovadas">0</span></h5><hr>
              <h5 class="title">Reprovadas: <span class="badge badge-danger float-right reprovadas">0</span></h5><hr>
              <h5 class="title">Testadas: <span class="badge badge-info float-right testadas">0</span></h5><hr>
              <h5 class="title">Carregadas: <span class="badge badge-primary float-right carregadas">0</span></h5>
            </div>
          </div>
        </div>

        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <button class="btn btn-danger btn-sm float-right" onclick="window.location.href='logout.php'">SAIR</button>
                    <h4 class="title"><i class="fa fa-check text-success"></i> APROVADAS</h4>
                    <div id="lista_aprovadas"></div>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="title"><i class="fa fa-times text-danger"></i> REPROVADAS</h4>
                    <div id="lista_reprovadas"></div>
                </div>
            </div>
        </div>
      </div>
    </div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>

<script>
$(document).ready(function() {
    var audio = new Audio('https://assets.mixkit.co/sfx/preview/mixkit-positive-interface-click-1112.mp3');
    
    $('.btn-play').click(function() {
        var lista = $('#lista').val().trim();
        var linhas = lista.split('\n');
        var total = linhas.length;

        if (lista === "") {
            Swal.fire({title: 'Erro', text: 'Insira uma lista!', icon: 'error'});
            return;
        }

        $('.carregadas').text(total);
        $('.btn-play').attr('disabled', true);
        $('.btn-stop').attr('disabled', false);

        linhas.forEach(function(data, index) {
            setTimeout(function() {
                $.ajax({
                    url: 'api.php',
                    type: 'POST',
                    data: { lista: data },
                    success: function(retorno) {
                        if (retorno.includes("APROVADA")) {
                            $('#lista_aprovadas').append(retorno + '<br>');
                            $('.aprovadas').text(parseInt($('.aprovadas').text()) + 1);
                            audio.play();
                        } else {
                            $('#lista_reprovadas').append(retorno + '<br>');
                            $('.reprovadas').text(parseInt($('.reprovadas').text()) + 1);
                        }
                        $('.testadas').text(parseInt($('.testadas').text()) + 1);
                        
                        if (parseInt($('.testadas').text()) == total) {
                            $('.btn-play').attr('disabled', false);
                            $('.btn-stop').attr('disabled', true);
                            Swal.fire({title: 'Finalizado!', icon: 'success'});
                        }
                    }
                });
            }, index * 1000); // Delay de 1 segundo entre testes
        });
    });

    $('.btn-stop').click(function() {
        location.reload();
    });
});
</script>
</body>
</html>