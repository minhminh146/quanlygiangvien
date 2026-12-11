test.php
<?php
// Nạp tự động tất cả thư viện đã cài bằng Composer
require __DIR__ . '/vendor/autoload.php';
 
use Carbon\Carbon;
 
// Thiết lập múi giờ và ngôn ngữ tiếng Việt
date_default_timezone_set('Asia/Ho_Chi_Minh');
Carbon::setLocale('vi');
 
$homNay = Carbon::now();
echo "Hôm nay: " . $homNay->format('d/m/Y H:i') . PHP_EOL;
echo "Thứ trong tuần: " . $homNay->translatedFormat('l') . PHP_EOL;
 
$ngayThi = Carbon::create(2026, 12, 20);
echo "Ngày thi kết thúc môn: " . $ngayThi->format('d/m/Y') . PHP_EOL;
echo "Còn lại: " . $homNay->diffInDays($ngayThi, true) . " ngày" . PHP_EOL;
echo "Diễn đạt thân thiện: " . $ngayThi->diffForHumans() . PHP_EOL;
 
$ngaySinh = Carbon::createFromFormat('d/m/Y', '15/08/2006');
echo "Tuổi của bạn: " . $ngaySinh->age . PHP_EOL;
