# MICROROBOTS_PROGRAMACION

Nos han encargado trasladar un juego de mesa a versión web.
El juego se llama Microrobots y a con;nuación se exponen sus instrucciones:
• El tablero està formado por 36 casillas dispuestas en 6 filas y 6 columnas.
• Cada casilla ;ene un número y un color de manera que no se repite.
• Hay 6 colores y 6 números, o sea las 36 combinaciones diferentes.
• El obje;vo del juego es lograr ir de una casilla (inicio) a otra (fin).
• Para ir del inicio al fin podemos hacer tantos movimientos como queramos.
• Los movimientos permi;dos solo se pueden hacer en la misma columna o
misma fila.
• Para poder hacer un movimiento ;enen que coincidir o el mismo color o el
mismo número de las casillas inicio y fin (mirar imagen).
Para la resolución de este supuesto tan solo nos quedaremos en la generación del
juego y en comprobar que los movimientos son permi;dos y válidos:
• Un movimiento está permi;do si se hace en la misma columna o fila.
• Un movimiento es válido si es permi;do y además coinciden color y/o número.
Disponemos del fichero enunciado.php donde está la estructura básica que deberás de
completar para la realización de la prueba.
Entregarás el archivo php que has confeccionado.
Ciclo 1DAW Módulo Programación
Actividad Examen 1a Evaluación
(3,5 puntos) Realiza el tablero.
Debes generar de manera aleatoria la simulación del tablero de 6x6 con los números y
colores. Como consejo y pista a seguir empieza generando todas las posibles
combinaciones de número+color y luego genera ya el tablero basándote en esas
cominaciones (si sigues este consejo: 1,5 puntos combinaciones + 2 puntos tablero).
(1,5 puntos) Dibuja el tablero.
El dibujo del tablero será a modo indica;vo como figura en la siguiente imagen:
(3 puntos) Comprueba una ;rada válida.
Al intentar un movimiento de una casilla a otra, comprueba que esta es válida.
(1 punto) Antes de comprobar si es válida indica si la ;rada que vas a realizar está
permi;da o no. Recuerda que es permi;da si el movimiento es en la misma fila o
columna.
(1 punto) Recoge en un formulario las filas y columnas de las casillas de inicio y fin del
moviento que vas a hacer (4 inputs).
NOTA1: Si no eres capaz de generar las combinaciones y el tablero, u;liza las
estructuras dadas $combinaciones y $tablero. No contarás con la puntuación de ese
apartado (3,5 puntos).
También puedes u;lizarlas y empezar por el resto; si ves que te sobra ;empo, puedes
entonces escribir las funciones para generar $combinaciones y $tablero.
NOTA2: Para el tablero, necesitaremos una varible de sesión (está en el fichero
enunciado.php). Se trata como cualquier variable, la única diferencia es su
nomenclatura: $\_SESSION['tablero']
