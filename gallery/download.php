<?php
// URL থেকে ফোল্ডারের নাম নাও
$folder_name = isset($_GET['folder']) ? $_GET['folder'] : '';

// 🚨 পরিবর্তন করা হয়েছে: ইনপুট ক্লিন করার জন্য preg_replace() বাদ দেওয়া হয়েছে।
// basename() ব্যবহার করা হয়েছে যাতে Path Traversal (../) আটকানো যায়।
// PHP স্বয়ংক্রিয়ভাবে URL ডিকোড করবে।
$safe_folder_name = basename($folder_name);

// এখন folder_path হবে নিরাপদ নাম
$folder_path = $safe_folder_name;
$zip_file_name = $safe_folder_name . '_gallery.zip';

// ফোল্ডারটি বিদ্যমান কিনা চেক করো
if (empty($safe_folder_name) || !is_dir($folder_path)) {
    // এখানে আপনি চাইলে ব্যবহারকারীকে gallery.php তে ফিরিয়ে দিতে পারেন বা শুধু error দেখাতে পারেন
    die("Error: ফোল্ডারটি খুঁজে পাওয়া যায়নি বা নাম অবৈধ: " . htmlspecialchars($safe_folder_name));
}

// ZipArchive ক্লাস আছে কিনা চেক করো
if (!class_exists('ZipArchive')) {
    die("Error: ZipArchive class এই সার্ভারে উপলব্ধ নয়। php.ini-এ এটি সক্রিয় করুন।");
}

$zip = new ZipArchive();
// জিপ ফাইলটি তৈরি করো (যদি না থাকে) বা ওভাররাইট করো (যদি থাকে)
if ($zip->open($zip_file_name, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("Error: জিপ ফাইল তৈরি করা যাচ্ছে না।");
}

/**
 * ফোল্ডারের ভেতরের ফাইলগুলো যোগ করার জন্য রিকার্সিভ ফাংশন
 * @param string $folder যে ফোল্ডারের ফাইল যোগ করতে হবে
 * @param ZipArchive $zip ZipArchive অবজেক্ট
 * @param string $rootPath জিপের মধ্যে পাথ তৈরি করার জন্য রুট পাথ
 */
function addFilesToZip($folder, $zip, $rootPath)
{
    //RecursiveDirectoryIterator ব্যবহার করে ফোল্ডারের ভেতরের সমস্ত ফাইল খুঁজে বের করা
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($folder, RecursiveDirectoryIterator::SKIP_DOTS), // SKIP_DOTS ডট ফাইল এড়িয়ে যায়
        RecursiveIteratorIterator::LEAVES_ONLY
    );

    foreach ($files as $name => $file) {
        // ডিরেক্টরিগুলো বাদ দাও
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            // জিপের মধ্যে পাথ তৈরি করা যাতে অপ্রয়োজনীয় ডিরেক্টরি না আসে
            // +1 কারণ আমরা ডিরেক্টরি সেপারেটর (/) বাদ দিতে চাই
            $relativePath = substr($filePath, strlen($rootPath) + 1);

            // জিপ ফাইলে ফাইলটি যোগ করো
            $zip->addFile($filePath, $relativePath);
        }
    }
}

// জিপ ফাইলে ফোল্ডারের ভেতরের কন্টেন্ট যোগ করো
addFilesToZip($folder_path, $zip, $folder_path);

// জিপ ফাইলটি বন্ধ করো (এতে ফাইল লেখা সম্পন্ন হয়)
$zip->close();

// ডাউনলোড হেডার সেট করো
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . basename($zip_file_name) . '"');
header('Content-Length: ' . filesize($zip_file_name));
header('Cache-Control: must-revalidate');
header('Pragma: public');

// জিপ ফাইলটি আউটপুট করো
readfile($zip_file_name);

// তৈরি করা জিপ ফাইলটি সার্ভার থেকে ডিলিট করে দাও (পরিষ্কার রাখার জন্য)
unlink($zip_file_name);

exit;
