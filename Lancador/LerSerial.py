import serial
import time
import os

# Configurações
PORTA = "COM3"
BAUDRATE = 9600

# Caminho do arquivo de status
PASTA = os.path.dirname(os.path.abspath(__file__))
ARQUIVO_STATUS = os.path.join(PASTA, "status.txt")


def salvar_status(status):

    with open(ARQUIVO_STATUS, "w", encoding="utf-8") as arquivo:
        arquivo.write(status)


def iniciar_comunicacao():

    print("Iniciando comunicação com Arduino...")

    while True:

        try:

            with serial.Serial(
                PORTA,
                BAUDRATE,
                timeout=1
            ) as arduino:

                print(f"Arduino conectado em {PORTA}")

                # Aguarda inicialização da conexão serial
                time.sleep(2)

                while True:

                    mensagem = arduino.readline().decode(
                        "utf-8",
                        errors="ignore"
                    ).strip()

                    if mensagem in ["LIGADO", "DESLIGADO"]:

                        salvar_status(mensagem)

                        print(f"Estado recebido: {mensagem}")

        except serial.SerialException as erro:

            print(f"Erro na comunicação: {erro}")

            print("Tentando reconectar em 2 segundos...")

            time.sleep(2)

        except KeyboardInterrupt:

            print("\nComunicação encerrada.")

            break


if __name__ == "__main__":

    iniciar_comunicacao()