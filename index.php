<?php 

$diceNumber = 1;
$diceFace =[
  1=>'<img src="./dice-1.png">',
  2=>'<img src="./dice-2.png">',
  3=>'<img src="./dice-3.png">',
  4=>'<img src="./dice-4.png">',
  5=>'<img src="./dice-5.png">',
  6=>'<img src="./dice-6.png">',
];

if(isset($_POST['roll'])){
  $diceNumber = rand(1,6);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>
    body{
      display: flex;
      justify-content:center ;
      align-items: center;
      height: 100vh;
    }
    .main{
      width: 500px;
      background-color: lightblue;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      border-radius: 1rem;
    }
    h1{
      background-color: white;
      width: 98%;
      border-radius: .8rem;
      text-align: center;
      margin-bottom: 2rem;
    }
    img{
      width: 300px;
      border-radius: 2.8rem;
      box-shadow: 5px 5px 20px black;
    }
    button{
      background-color: #252525;
      color: white;
      padding: 1rem 1.4rem;
      font-size: 1.4rem;
      border-radius: .8rem;
      margin-top: 1rem;
      border: none;
    }
     button:hover{
      background-color: black;
      cursor: pointer;
     }
     p{
      font-weight: 
      bold;
      font-size: 1.2rem;
     }
  </style>
</head>
<body>
  <div class="main">
    <h1>Ludo Dice</h1>
    <div>
      <?php echo $diceFace[$diceNumber] ?>
    </div>
    <p><?php echo "Rolled Number: $diceNumber" ?></p>
    <form action="" method="POST">
      <button name="roll">Roll Dice</button>
    </form>
  </div>
</body>
</html>
