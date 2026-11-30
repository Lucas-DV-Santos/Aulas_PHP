
import os
import json
import time
import threading
import serial

from http.server import HTTPServer, SimpleHTTPRequestHandler

PORTA = "COM3"
BAUDRATE = 9600
PORTA_WEB = 8000

PASTA = os.path.dirname(os.path.abspath(__file__))

dados = None
reacao = None
bloqueio = threading.Lock()
arduino = None


def ler_arduino():
    global dados, reacao

    print("Aguardando dados do Arduino...")

    while True:
        try:
            linha = arduino.readline().decode(
                "utf-8",
                errors="ignore"
            ).strip()

            if not linha:
                continue

            try:
                novo_dado = json.loads(linha)

                with bloqueio:
                    if "tempoFixo" in novo_dado:
                        dados = novo_dado

                    elif "reacao" in novo_dado:
                        reacao = novo_dado["reacao"]

                print("Dados recebidos:", novo_dado)

            except json.JSONDecodeError:
                print("Mensagem inválida:", linha)

        except serial.SerialException as erro:
            print("Erro na comunicação serial:", erro)
            break


class Servidor(SimpleHTTPRequestHandler):

    def __init__(self, *args, **kwargs):
        super().__init__(
            *args,
            directory=PASTA,
            **kwargs
        )

    def enviar_json(self, conteudo):
        corpo = json.dumps(conteudo).encode("utf-8")

        self.send_response(200)
        self.send_header(
            "Content-Type",
            "application/json; charset=utf-8"
        )
        self.send_header(
            "Content-Length",
            str(len(corpo))
        )
        self.send_header(
            "Access-Control-Allow-Origin",
            "*"
        )
        self.send_header("Cache-Control", "no-store")
        self.end_headers()

        self.wfile.write(corpo)

    def do_GET(self):
        global reacao

        caminho = self.path.split("?")[0]

        if caminho == "/dados":
            with bloqueio:
                if dados is None:
                    resposta = {
                        "disponivel": False,
                        "reacao": reacao
                    }
                else:
                    resposta = dados.copy()
                    resposta["disponivel"] = True
                    resposta["reacao"] = reacao

            self.enviar_json(resposta)
            return

        if caminho == "/iniciar_reacao":
            with bloqueio:
                reacao = None

            arduino.write(b"INICIAR_REACAO\n")

            self.enviar_json({
                "sucesso": True
            })
            return

        super().do_GET()


if __name__ == "__main__":

    try:
        print("--------------------------------")
        print("SISTEMA F1 STARTING LIGHTS")
        print("--------------------------------")

        print("Conectando ao Arduino...")

        arduino = serial.Serial(
            PORTA,
            BAUDRATE,
            timeout=1
        )

        time.sleep(2)

        print("Arduino conectado!")

        thread = threading.Thread(
            target=ler_arduino,
            daemon=True
        )

        thread.start()

        servidor = HTTPServer(
            ("127.0.0.1", PORTA_WEB),
            Servidor
        )

        print("--------------------------------")
        print("Servidor iniciado!")
        print("Acesse: http://localhost:8000")
        print("--------------------------------")

        servidor.serve_forever()

    except serial.SerialException as erro:
        print("Erro na conexão com Arduino:", erro)
        print("Verifique a porta COM3 e feche o Monitor Serial.")

    except OSError as erro:
        print("Erro ao iniciar o servidor:", erro)

    except KeyboardInterrupt:
        print("\nServidor encerrado.")

    finally:
        if arduino is not None and arduino.is_open:
            arduino.close()
