<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora PHP</title>

    <style>

        body {
            background-color: rgba(235,235,235,1);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100dvh;
        }

        button {
            width: 100%;
            height: 90%;
            border: none;
            background-color: rgba(225,225,225,1);
            border-radius: 0.5rem;
        }

        button:hover {
            cursor: pointer;
        }

        .blocoCalculadora {
            background-color: white;
            width: 40%;
            height: 50%;
            padding: 0.5rem;
            border-radius: 1rem;
            border: 1px solid rgba(0,0,0, 0.25);

        }

        .table{
            width: 100%;
            height: 73%;
        }

        .table tr td {
            margin: 100px;
        }

        #botaoIgual {
            background-color: rgb(3, 129, 3);
        }

        .visor {
            height: 20%;
            border: 1px solid rgba(0,0,0,0.25);
            border-radius: 1rem;
            background-color: rgba(245,245,245,1);
            margin-bottom: 8px;
            display: flex;
            flex-direction: row-reverse;
            align-items: center;
            padding: 0px 10px;
        }

    </style>
</head>
<body>

    
    

    <section class="blocoCalculadora">
        <form action="FazCalculo.php" method="post" id="form">
                    <input type="hidden" id="inputNumero1" name="valor1" disable>
                    <input type="hidden" id="inputOperacao" name="operacao" disable>
                    <input type="hidden" id="inputNumero2" name="valor2" disable>
        </form>
        <div class="visor">
            <p id="pVisor"></p>
        </div>

        <table class="table">
            <tr>
                <td><button type="button" onclick="clicouNumero(this)" value="7">7</button></td>
                <td><button type="button" onclick="clicouNumero(this)" value="8">8</button></td>
                <td><button type="button" onclick="clicouNumero(this)" value="9">9</button></td>
                <td><button type="button" onclick="clicouOperacao(this)" value="+">+</button></td>
            </tr>
            <tr>
                <td><button type="button" onclick="clicouNumero(this)" value="4">4</button></td>
                <td><button type="button" onclick="clicouNumero(this)" value="5">5</button></td>
                <td><button type="button" onclick="clicouNumero(this)" value="6">6</button></td>
                <td><button type="button" onclick="clicouOperacao(this)" value="-">-</button></td>
            </tr>
            <tr>
                <td><button type="button" onclick="clicouNumero(this)" value="1">1</button></td>
                <td><button type="button" onclick="clicouNumero(this)" value="2">2</button></td>
                <td><button type="button" onclick="clicouNumero(this)" value="3">3</button></td>
                <td><button type="button" onclick="clicouOperacao(this)" value="*">*</button></td>
            </tr>
            <tr>
                <td></td>
                <td><button type="button" onclick="clicouNumero(this)" value="0">0</button></td>
                <td><button type="button" onclick="clicouNumero(this)" value=".">.</button></td>
                <td><button type="button" onclick="clicouOperacao(this)" value="/">/</button></td>
            </tr>

            <tr>
                <td></td>
                <td></td>
                <td colspan="2">
                    <button type="button" id="botaoIgual" onclick="enviar()">=</button>    
                </td>
            </tr>
        </table>

        
    </section>

    
    <script>

        const inputNumero1 = document.getElementById("inputNumero1");
        const inputOperacao = document.getElementById("inputOperacao");
        const inputNumero2 = document.getElementById("inputNumero2");

        const form = document.getElementById("form");

        const pVisor = document.getElementById("pVisor");
        let valor = "";
        let teveOperacao = false

        let n1 = 0;
        let operacao = "";
        let n2 = 0;

        function clicouNumero(btn) {
            valor+=btn.value;
            pVisor.innerHTML=valor
        }

        function clicouOperacao(btn) {

            if (teveOperacao==false) {
                operacao=btn.value;
                if (valor=="") {
                    valor="0"
                }
                n1 = parseFloat(valor)
                valor=""
                pVisor.innerHTML=""

                teveOperacao=true
            }
            else {
                alert("Já houve uma operação!")
            }
        }

        function enviar() {

            if (valor=="") {
                valor="0"
            }
            n2=parseFloat(valor);

            inputNumero1.value=n1;
            inputOperacao.value=operacao;
            inputNumero2.value=n2;

            form.submit();
        }

    </script>
</body>
</html>