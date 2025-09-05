<?php
session_start();

include("db.php");


if (isset($_SESSION['id'])) {
} else {
    header("Location: ../../index.php");
}
?>
<?php
$county = 1;
$total = 0;
if (isset($_POST['final'])) {
    // Loop through 'ada' and 'ans' variables, checking each one
    while (isset($_POST['ada' . $county]) && isset($_POST['ans' . $county])) {
        if ($_POST['ada' . $county] == $_POST['ans' . $county]) {
            $total += 2; // Correct answer, add 2 to the score
        }
        $county++; // Move to the next 'ada' and 'ans' pair
    }
    $_SESSION['score'] = $total; // Save the score in the session
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholarly</title>
    <link rel="icon" type="image/jpg" href="../../images/sch.jpg">
    <link rel="stylesheet" href="../../bootstrap/css/bootstrap.min.css">

    <script src="https://kit.fontawesome.com/bdac33f4cb.js" crossorigin="anonymous"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
        }

        body {
            background-color: white;
            margin: 0;
            font-family: ' Bell MT';
        }

        header {
            background-color: grey;
            color: black;
            height: 100px;
            width: 100%;
            margin: 0;
            position: relative;
        }

        #countdown {
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: bold;
            margin: 0;
            position: absolute;
            top: 15%;
            left: 90%;
        }

        #fluid {
            font-size: large;
            font-family: 'Bahnschrift Condensed';
            color: white;
            background-color: rgba(99, 96, 96, 0.366);
            position: absolute;
            top: 10%;
            left: 21%;
            margin: 0;
            padding: 10px;
            border: none;
            border-radius: 10%;
        }

        #fluid:hover {
            background-color: hsl(0, 0%, 40%);
        }

        #fluid:active {
            background-color: hsl(0, 0%, 50%);
        }


        #calculator {
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            background-color: hsl(0, 0%, 15%);
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
            max-width: 500px;
            overflow: hidden;
            width: 400px;
        }

        #body {
            border-radius: 15px;
            max-width: 500px;
            display: none;
            z-index: 999;
            width: 400px;
            position: absolute;
            left: 35%;
            top: 30%;
            backdrop-filter: blur(10px);
            box-shadow: -10px 0 10px rgba(0, 0, 0, 0.1);
            height: 574px;
        }

        #log {
            border-radius: 15px;
            max-width: 500px;
            display: none;
            z-index: 999;
            width: 600px;
            position: absolute;
            left: 35%;
            top: 90%;
            backdrop-filter: blur(10px);
            box-shadow: 10px 10px 10px black;
            height: 250px;
            background-color: rgba(255, 255, 255, 0);
            font-family: ' Bell MT';
            color: black;
            font-size: x-large;
            padding: 50px;
        }

        #submit {
            border-radius: 15px;
            max-width: 500px;
            display: none;
            z-index: 999;
            width: 600px;
            position: absolute;
            left: 35%;
            top: 90%;
            backdrop-filter: blur(10px);
            box-shadow: 10px 10px 10px black;
            height: 250px;
            background-color: rgba(255, 255, 255, 0);
            font-family: ' Bell MT';
            color: black;
            font-size: x-large;
            padding: 50px;
        }

        article {
            width: 5%;
            background-color: transparent;
            float: left;
        }

        #aside {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 5px;
            width: 300px;
            margin-top: 50px;
            padding: 30px;
            float: left;
        }

        #aside>button {
            color: black;
            font-size: 1.5rem;
            font-weight: bold;
            background-color: hsl(0, 0%, 90%);
        }

        #aside>button:active {
            background-color: hsl(0, 0%, 80%);
        }

        #display {
            width: 100%;
            padding: 20px;
            font-size: 5rem;
            text-align: left;
            border: none;
            color: white;
            background-color: hsl(0, 0%, 20%);

        }

        #keys {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            padding: 20px;

        }

        div button {
            width: 60px;
            height: 60px;
            border: none;
            background-color: hsl(0, 0%, 30%);
            color: white;
            font-size: 3rem;
            font-weight: bold;
            cursor: pointer;
            font-family: 'Bell MT';
            border-radius: 15px;
        }

        div button:hover {
            background-color: hsl(0, 0%, 40%);
        }

        div button:active {
            background-color: hsl(0, 0%, 50%);
        }

        .operator-btn {
            background-color: hsl(35, 100%, 55%);
        }

        .operator-btn:hover {
            background-color: hsl(35, 100%, 65%);
        }

        .operator-btn:active {
            background-color: hsl(35, 100%, 75%);
        }

        #btn {
            background-color: white;
            color: black;
        }

        #btn:hover {
            background-color: hsl(0, 0%, 90%);
        }

        #btn:active {
            background-color: hsl(0, 0%, 80%);
        }

        section div {
            padding: 20px;
            margin-left: 50px;
            position: absolute;
            bottom: 0;
        }

        section div button {
            margin: 8px;
            width: 100px;
            height: 40px;
            font-family: 'Bell MT';
            font-size: medium;
            font-weight: lighter;
        }

        section {
            width: 800px;
            margin-left: 50px;
            padding: 40px;
            float: left;
        }

        span p {
            font-size: large;
        }

        .fieldset {
            display: none;
        }

        #load_questions {
            position: relative;
        }

        fieldset {
            position: absolute;
            top: 0;
        }

        form input {
            cursor: pointer;
        }
    </style>

</head>

<body>
    <header>
        <div id="body" style="background-color: white;">
            <button onclick="hide()" id="btn"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="black">
                    <path d="m256-200-56-56 224-224-224-224 56-56 224 224 224-224 56 56-224 224 224 224-56 56-224-224-224 224Z" />
                </svg></button>
            <div id="calculator">
                <input id="display" readonly>
                <div id="keys">
                    <button onclick="appendToDisplay('+')" class="operator-btn">+</button>
                    <button onclick="appendToDisplay('7')">7</button>
                    <button onclick="appendToDisplay('8')">8</button>
                    <button onclick="appendToDisplay('9')">9</button>
                    <button onclick="appendToDisplay('-')" class="operator-btn">-</button>
                    <button onclick="appendToDisplay('4')">4</button>
                    <button onclick="appendToDisplay('5')">5</button>
                    <button onclick="appendToDisplay('6')">6</button>
                    <button onclick="appendToDisplay('*')" class="operator-btn">x</button>
                    <button onclick="appendToDisplay('1')">1</button>
                    <button onclick="appendToDisplay('2')">2</button>
                    <button onclick="appendToDisplay('3')">3</button>
                    <button onclick="appendToDisplay('/')" class="operator-btn">/</button>
                    <button onclick="appendToDisplay('0')">0</button>
                    <button onclick="appendToDisplay('.')">.</button>
                    <button onclick="calculate()">=</button>
                    <button onclick="clearDisplay()" class="operator-btn">C</button>
                </div>

            </div>
        </div>
        <div id="log">
            Are you sure you want to Quit the Exam Interface ?
            <div style="position:absolute; left: 60%; top: 70%;">
                <button onclick="yes()" style="font-size: large; font-weight: 300; padding: 10px; height: 50px; width: 80px;">Yes</button>
                <button onclick="no()" style="font-size: large; font-weight: 300; padding: 10px; height: 50px; width: 80px;">No</button>
            </div>
        </div>
        <div id="submit">
            Do You really want to Submit and End this Exam ?
            <div style="position:absolute; left: 60%; top: 70%;">
                <button onclick="cancel()" style="font-size: large; font-weight: 300; padding: 10px; height: 50px; width: 80px;">Cancel</button>
                <button style="font-size: large; font-weight: 300; padding: 10px; height: 50px; width: 80px;">Submit</button>
            </div>
        </div>
        <?php
        $conn = mysqli_connect('localhost', 'root', 'marzooQ123@', 'signup');
        if (isset($_GET['topic']) && isset($_GET['subject'])) {
            $hey = $_GET['topic'];
            $you = $_GET['subject'];
            $_SESSION['topic'] = $hey;
            $_SESSION['subject'] = $you;
            $query = mysqli_query($conn, "SELECT * FROM `exam` WHERE topic = '$hey' AND subjects = '$you'");
            $fetch  = mysqli_fetch_assoc($query);
        }
        ?>

        <i class="btn" style="color: black; font-family: sans serif; font-weight:bold; font-size: 130%; position: absolute; left: 6%; top: 75%; background-color: white; height: 30px;"><?php echo $fetch['subjects']; ?></i>
        <span>
            <button id="fluid" onclick="logout()" style="position: absolute; left: 2%; top: 10%;" class="btn btn"><i class="fa-solid fa-right-from-bracket fa-rotate-180"></i> Log Out</button>
        </span>
        <span>
            <button id="fluid" style="width: 150px; position: absolute; left: 130px; top: 10%; background-color: rgba(99, 96, 96, 0.114); font-size:small;" class="btn btn"><b class="fa-solid fa-user fa-beat"><?php echo ucwords(stristr($_SESSION['username'], " ")); ?></b></button>
        </span>
        <span id="countdown"></span>
        <span>
            <button id="fluid" class="btn btn" onclick="calculator()"><i class="fa-solid fa-calculator"></i> Calculator</button>
        </span>
    </header>


    <div class="container-fluid">
        <main>
            <aside id="aside">
                <button>1</button>
                <button>2</button>
                <button>3</button>
                <button>4</button>
                <button>5</button>
                <button>6</button>
                <button>7</button>
                <button>8</button>
                <button>9</button>
                <button>10</button>
            </aside>
            <article></article>
            <section>

                <form id="load_questions" action="" method="post">
                    <?php


                    $hey = $_SESSION['topic'];
                    $you = $_SESSION['subject'];
                    $res = mysqli_query($conn, "SELECT * FROM `exam` WHERE topic = '$hey' AND subjects = '$you'");
                    $count = mysqli_num_rows($res);

                    if ($count == 0) {
                        echo "over";
                    } else {
                        $uid = 1;
                        while ($fetch = mysqli_fetch_array($res)) {
                            extract($fetch);

                            echo '<fieldset id="que-' . $uid . '" class="fieldset">' . $uid . '<p style="font-family: Brooklyn; font-size: larger; text-indent: 5%;">' . $questions . '</p>
         <p><span style="font-family: Aachen BT;">A </span><input type="radio"  value ="A" name="ada' . $uid . '" id="ada' . $uid . '"><label>' . $opt_a . '</label></p>
         <p><span style="font-family: Aachen BT;">B </span><input type="radio" value ="B" name="ada' . $uid . '" id="ada' . $uid . '"><label>' . $opt_b . '</label></p>
        <p><span style="font-family: Aachen BT;">C </span><input type="radio" value ="C" name="ada' . $uid . '" id="ada' . $uid . '"><label>' . $opt_c . '</label></p>
        <p><span style="font-family: Aachen BT;">D </span><input type="radio" value ="D" name="ada' . $uid . '" id="ada' . $uid . '"><label>' . $opt_d . '</label></p>
        <input type="hidden" value ="' . $right_answer . '" name="ans' . $uid . '" id="ans' . $uid . '"></fieldset>';

                            $uid++;
                        }
                    }

                    ?>
                    <div>
                        <?php
                        echo '
                    <button type="button" id="prev_btn" class="btn btn-secondary"><i class="fa-solid fa-chevron-left fa-beat-fade"></i> Previous</button>
                                  
                    <button type="button" name="btn" id="next_btn" class="btn btn-light">Next  <i class="fa-solid fa-chevron-right fa-beat-fade"></i></button>
                   
                    <button type="submit" name="final" class="btn btn-secondary" id="sub_btn" >Submit</button>';
                        ?>
                    </div>
                </form>



            </section>
            <div>
                <i style="float: left; font-size: large; padding-top: 70px; padding-right: 7px; font-weight: bold;">Question</i>
                <div id="current_que" style="float: left; font-size: large; padding-top: 70px; font-weight: bold;"> </div>
                <div style="float: left; font-size: large; font-weight: bold; padding-top: 70px;">/</div>
                <div id="total_que" style="float: left; font-size: large; padding-top: 70px; font-weight: bold;"><?= --$uid ?></div>
            </div>
        </main>

    </div>
    <button id="myBtn" data-toggle="modal" data-target="#myModal" hidden>Click</button>

    <div class="modal" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Your Result</h4>
                    <button type="button" id="redirect1" class="close" data-dismiss="modal">&times;</button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <center>
                        <h3>Congratulation...</h3>
                        <h1 style="font-size: 45px;">Exam Score</h1>
                        <p style="font-size: 35px;"><?php if (isset($_SESSION['score'])) {
                                                        echo $_SESSION['score'] . "/20";
                                                    } ?> </p>
                        <p style="font-size: 25px;"><?php if ($_SESSION['score'] <= 10) {
                                                        echo "Better luck next time!";
                                                    } ?> </p>
                    </center>
                </div>

                <!-- Modal footer -->
                <div class="modal-footer">
                    <button type="button" id="redirect2" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>



    <script src="../jquery.js"></script>
    <script src="../../bootstrap/js/bootstrap.min.js"></script>

    <?php
    if (isset($_SESSION['score'])) {

        $btn = '
        <script> 
        let button = document.getElementById("myBtn");
        button.click();
        </script>';
        if ($btn) {
            echo $btn;
            unset($_SESSION['score']);
        }
    }

    ?>

    <script>
        document.getElementById("redirect1").addEventListener("click", () => {
            window.location.href = "../exam.php";
        })
        document.getElementById("redirect2").addEventListener("click", () => {
            window.location.href = "../exam.php";
        })

        const startingMinutes = 10;
        let time = startingMinutes * 60;

        const countdownEl = document.getElementById('countdown');

        let clearer = setInterval(updateCountdown, 1000);

        function updateCountdown() {
            const minutes = Math.floor(time / 60);
            let seconds = time % 60;

            seconds = seconds < 10 ? '0' + seconds : seconds;

            countdownEl.innerHTML = `00:0${minutes}:${seconds}`;
            time--;

            if (countdownEl.innerHTML == `00:00:00`) {
                let final = document.getElementById("sub_btn");
                final.click();
                countdownEl.innerHTML = "";
            }
        }

        function yes() {
            const log_out = document.getElementById("sub_btn");
            log_out.click();
        }

        const display = document.getElementById("display");

        function appendToDisplay(input) {
            display.value += input;

        }

        function clearDisplay() {
            display.value = "";

        }

        function calculate() {
            try {
                display.value = eval(display.value);
            } catch (error) {
                display.value = "Error";

            }
        }

        function calculator() {
            const calc = document.getElementById("body");

            calc.style.display = "inline-block";
        }

        function hide() {
            const calc = document.getElementById("body");

            calc.style.display = "none";
        }

        function logout() {
            const log_out = document.getElementById("log");

            log_out.style.display = "inline-block";
        }

        function submit() {
            const log_out = document.getElementById("submit");

            log_out.style.display = "inline-block";
        }

        function no() {
            const log_out = document.getElementById("log");

            log_out.style.display = "none";
        }

        function cancel() {
            const log_out = document.getElementById("submit");

            log_out.style.display = "none";
        }


        let currentstate = 1;
        document.getElementById(`que-${currentstate}`).style.display = "block";

        document.getElementById("current_que").innerHTML = currentstate;
        //NEXT BUTTON
        document.getElementById("next_btn").addEventListener("click", () => {

            if (currentstate == <?php echo $uid; ?>) {
                currentstate = currentstate;
                document.getElementById(`que-${currentstate}`).style.display = "block";
            } else {
                document.getElementById(`que-${currentstate}`).style.display = "none";
                currentstate++;
                document.getElementById("current_que").innerHTML = currentstate;
                document.getElementById(`que-${currentstate}`).style.display = "block";
            }
        })
        //PREVIOUS BUTTON
        document.getElementById("prev_btn").addEventListener("click", () => {

            if (currentstate == 1) {
                currentstate = currentstate;
                document.getElementById(`que-${currentstate}`).style.display = "block";
            } else {
                document.getElementById(`que-${currentstate}`).style.display = "none";
                currentstate--;
                document.getElementById("current_que").innerHTML = currentstate;
                document.getElementById(`que-${currentstate}`).style.display = "block";
            }
        })
    </script>



</body>

</html>