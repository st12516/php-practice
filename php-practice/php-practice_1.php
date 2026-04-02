<?php
// Q1 変数と文字列
$name = '北原';
echo '私の名前は「' . $name . '」です。';

// Q2 四則演算
$num = 5*4;
echo $num . "\n"; 
echo $num /= 2;

// Q3 日付操作
$time = 'Y年m月d日 H時i分s秒';
date_default_timezone_set('Asia/Tokyo');
echo date('現在の時刻は、' .$time. 'です。');

// Q4 条件分岐-1 if文
$device = 'mac';

if ($device == 'windows') {
    echo '使用OSは、windowsです。';
} else {
    if ($device == 'mac') {
        echo '使用OSは、macです。';
    } else {
        echo 'どちらでもありません。';
    }
}

// Q5 条件分岐-2 三項演算子
$age = 19;
$message = ($age > 18) ? '成人です。' : '未成年です。';

echo $message;

// Q6 配列
$array = ['東京都', '神奈川県', '栃木県', '千葉県', '茨城県', '埼玉県', '群馬県'];
echo $array[2] . 'と' . $array[3] . 'は関東地方の都道府県です。';

// Q7 連想配列-1
$array = [
    '東京' => '新宿区', 
    '神奈川' => '横浜市', 
    '千葉' => '千葉市', 
    '埼玉' => 'さいたま市', 
    '栃木' => '宇都宮市', 
    '群馬' => '前橋市', 
    '茨城' => '水戸市'];

foreach ($array as $value) {
    echo $value . "\n";
}

// Q8 連想配列-2
$array = [
    '東京' => '新宿区', 
    '神奈川' => '横浜市', 
    '千葉' => '千葉市', 
    '埼玉' => 'さいたま市', 
    '栃木' => '宇都宮市', 
    '群馬' => '前橋市', 
    '茨城' => '水戸市'];

foreach ($array as $key => $value) {
    if ($key == '埼玉') {
        echo '埼玉県の県庁所在地は、さいたま市です。';
    }
}

// Q9 連想配列-3
$array = [
    '東京都' => '新宿区', 
    '神奈川県' => '横浜市', 
    '千葉県' => '千葉市', 
    '埼玉県' => 'さいたま市', 
    '栃木県' => '宇都宮市', 
    '群馬県' => '前橋市', 
    '茨城県' => '水戸市',
    '北海道' => '札幌市',
    '福岡県' => '福岡市'];
    
$kanto = ['東京都', '神奈川県', '千葉県', '埼玉県', '栃木県', '群馬県', '茨城県'];

foreach ($array as $key => $value) {
    if (in_array($key, $kanto)) {
        echo $key . 'の県庁所在地は、'. $value . 'です。' . "\n";
} else {
        echo $key . 'は関東地方ではありません。' . "\n";
    }
}

// Q10 関数-1
function hello($name)
{
    return $name . 'さん、こんにちは。';
}

echo hello('金谷') . "\n";
echo hello('安藤') . "\n";

// Q11 関数-2
function calcTaxInPrice($price) {
    return $price * 1.1;
}

$price = 1000;
$taxInPrice = calcTaxInPrice($price);

echo $price . "円の商品の税込価格は" . $taxInPrice . "円です。";

// Q12 関数とif文
function distinguishNum ($num)
{
    if ($num % 2 == 0) {
        return $num . "は偶数です。";
    } else {
        return $num . "は奇数です。";
    }
}

echo distinguishNum(11) . "\n";
echo distinguishNum(24) . "\n";

// Q13 関数とswitch文
function evaluateGrade($score)
{
    switch ($score) {
    case 'A':
    case 'B':
        return '合格です。';
        break;

    case 'C':
        return '合格ですが追加課題があります。';
        break;

    case 'D':
        return '不合格です。';
        break;

    default:
        return '判定不明です。講師に問い合わせてください。';
        break;
  }
}

echo evaluateGrade('A') . "\n";
echo evaluateGrade('Z') . "\n";

?>