<?php
session_start();
?>
<html>

<head>
    <meta charset="utf-8" />
    <link rel="stylesheet" href="//fonts.googleapis.com/css?family=Open+Sans" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
    <link href="microbots.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>ex1aEval</title>
</head>

<body>
    <nav class="navbar navbar-expand navbar-dark fixed-top bg-dark">
        <div class="container-fluid">
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto ms-3 mb-2 mb-lg-0 h-100">
                    <li class="nav-item">
                        <img src="images/logo.png" alt="logo" class="logo" />
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-1">
        <h1>Examen 1a Evaluación</h1>
        <form method="post" action="" class="mt-1">
            <div class="mb-3">
                <label for="layout" class="form-label">Fila inicio</label>
                <select name="startRow" id="layout" class="form-select">
                    <option value="">-- Please choose --</option>
                    <option value=0>1</option>
                    <option value=1>2</option>
                    <option value=2>3</option>
                    <option value=3>4</option>
                    <option value=4>5</option>
                    <option value=5>6</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="layout" class="form-label">Columna inicio</label>
                <select name="startColumn" id="layout" class="form-select">
                    <option value="">-- Please choose --</option>
                    <option value=0>1</option>
                    <option value=1>2</option>
                    <option value=2>3</option>
                    <option value=3>4</option>
                    <option value=4>5</option>
                    <option value=5>6</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="layout" class="form-label">Fila fin</label>
                <select name="endRow" id="layout" class="form-select">
                    <option value="">-- Please choose --</option>
                    <option value=0>1</option>
                    <option value=1>2</option>
                    <option value=2>3</option>
                    <option value=3>4</option>
                    <option value=4>5</option>
                    <option value=5>6</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="layout" class="form-label">Columna fin</label>
                <select name="endColumn" id="layout" class="form-select">
                    <option value="">-- Please choose --</option>
                    <option value=0>1</option>
                    <option value=1>2</option>
                    <option value=2>3</option>
                    <option value=3>4</option>
                    <option value=4>5</option>
                    <option value=5>6</option>
                </select>
            </div>
            <input type="submit" name="submit" value="Movimiento">
        </form>
        <?php
        if (isset($_POST["submit"]) && $_POST["submit"] === "Movimiento") {
            $layout = htmlspecialchars($_POST["layout"] ?? "", ENT_QUOTES);
        }
   
        $startRow = htmlspecialchars($_POST['startRow'] ?? "", ENT_QUOTES);
        $startColumn = htmlspecialchars($_POST['startColumn'] ?? "", ENT_QUOTES);
        $endRow = htmlspecialchars($_POST['endRow'] ?? "", ENT_QUOTES);
        $endColumn = htmlspecialchars($_POST['endColumn'] ?? "", ENT_QUOTES);

        $board=board();
        
        if (!isset($_SESSION['board'])) {
            $_SESSION['board'] = board();
        }
        $board = $_SESSION['board'];
        
        draw($board);

        if ($startRow !== "" && $startColumn !== "" && $endRow !== "" && $endColumn !== "") {
            echo move($board, $startRow, $startColumn, $endRow, $endColumn);
        } else {
            echo "<br>No se ha producido movimiento.";
        }
        
        function board(): array
        {
            $board = [];
            $colors = ["RED", "WHI", "BLU", "PIN", "GRE", "YEL"];
            $unic = [];
            for ($i = 0; $i < 6; $i++) {
                for ($j = 0; $j < 6; $j++) {
                    do {
                        $num = rand(1, 6);
                        $color = $colors[array_rand($colors)];
                        $combination = [$num, $color];
                    } while (in_array($combination, $unic));

                    $unic[] = $combination;
                    $board[$i][$j] = [
                        "num" => $num,
                        "color" => $color
                    ];
                }
            }
            return $board;
        }

        function draw(array $board): void{
            echo '<table border="1" style="border-collapse: collapse; text-align: center;">';
            foreach ($board as $key) {
                echo "<tr>";
                foreach ($key as $value) {
                    $num = $value['num'];
                    $color = $value['color'];
                    $imagen = "images/{$num}_{$color}.png";
                    echo "<td><img src='$imagen' alt='{$num}_{$color}' width='50' height='50'></td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        }

        function move(array $board, int $startRow, int $startColumn, int $endRow, int $endColumn): string
        {
            $initial = $board[$startRow][$startColumn];
            $final = $board[$endRow][$endColumn];
            if ($startRow !== $endRow && $startColumn !== $endColumn) {
                return "<br>Tirada no permitida <br> El movimiento es: " . $initial["num"] . "-" . $initial["color"] . " a " . $final["num"] . "-" . $final["color"];
            } elseif ($initial["num"] != $final["num"] && $initial["color"] != $final["color"]) {
                return "<br>Tirada permitida<br>Pero no válida <br> El movimiento es: " . $initial["num"] . "-" . $initial["color"] . " a " . $final["num"] . "-" . $final["color"];
            } else {
                return "<br>Tirada permitida<br>Tirada válida <br>El movimiento es: " . $initial["num"] . "-" . $initial["color"] . " a " . $final["num"] . "-" . $final["color"];
            }
        }
        ?>
</body>

</html>