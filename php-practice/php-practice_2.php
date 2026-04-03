<?php
// Q1 tic-tac問題
echo ("1から100までのカウントを開始します\n\n");

function number()
{
    for ($i = 1; $i <= 100; $i++) {
    if ($i % 4 == 0 && $i % 5 == 0) {
        echo "tic-tac\n";
    } elseif ($i % 4 == 0) {
        echo "tic\n";
    } elseif ($i % 5 == 0) {
        echo "tac\n";
    } else {
        echo ($i) . "\n";
    }
  }
}

number();

// Q2 多次元連想配列
//問題1
//var_dump($personalInfos);

echo $personalInfos[1]['name'] . "の電話番号は" . $personalInfos[1]['tel'] . "です。";

//問題2
//var_dump($personalInfos);

$counter = 1;
foreach ($personalInfos as $key) {
    if ($personalInfos) {
        echo $counter . '番目の' . $key['name'] . 'のメールアドレスは' . $key['mail'] . 'で、電話番号は' . $key['tel'] . "です。\n";
        $counter++;
  }
}
//問題3
$ageList = [25, 30, 18];

$counter = 0;

foreach ($personalInfos as &$key){
    $key['age'] = $ageList[$counter];
    $counter++;
}

//var_dump($personalInfos);

// Q3 オブジェクト-1
$student = new student (120, "山田");
echo "学籍番号" . $student->studentId . "番の生徒は" . $student->studentName . "です。";

// Q4 オブジェクト-2
//変更箇所のみ記載をするとエラーとなるため、すべて記載しています。
class Student
{
    public $studentId;
    public $studentName;

    public function __construct($id, $name)
    {
        $this->studentId = $id;
        $this->studentName = $name;
    }

    public function attend($subject)
    {
        echo $this->studentName. "は" . $subject . "の授業に参加しました。学籍番号：" . $this->studentId;
    }
}

$yamada = new Student(120, '山田');
$yamada->attend('PHP');

// Q5 定義済みクラス
//問題1
$date = new DateTime('2026-04-02');
$date->modify('-1 month');
echo $date->format('Y-m-d');

//問題2
$originalTime = new DateTime("1992-04-25");
$targetTime = new DateTime("2026-04-02");
$interval = $originalTime->diff($targetTime);
echo "あの日から". $interval->format("%a"), "日経過しました。";

?>