// var sheetName = 'Sheet1';
// var scriptProp = PropertiesService.getScriptProperties();

// function intialSetup() {
//   var activeSpreadsheet = SpreadsheetApp.getActiveSpreadsheet();
//   scriptProp.setProperty('key', activeSpreadsheet.getId());
// }

// function doPost(e) {
//   var lock = LockService.getScriptLock();
//   lock.tryLock(10000);

//   try {
//     var doc = SpreadsheetApp.openById(scriptProp.getProperty('key'));
//     var sheet = doc.getSheetByName(sheetName);

//     var headers = sheet.getRange(1, 1, 1, sheet.getLastColumn()).getValues()[0];
//     var nextRow = sheet.getLastRow() + 1;

//     var newRow = headers.map(function (header) {
//       return header === 'timestamp' ? new Date() : e.parameter[header];
//     });

//     sheet.getRange(nextRow, 1, 1, newRow.length).setValues([newRow]);

//     return ContentService.createTextOutput(
//       JSON.stringify({ result: 'success', row: nextRow })
//     ).setMimeType(ContentService.MimeType.JSON);
//   } catch (e) {
//     return ContentService.createTextOutput(
//       JSON.stringify({ result: 'error', error: e })
//     ).setMimeType(ContentService.MimeType.JSON);
//   } finally {
//     lock.releaseLock();
//   }
// }
document.addEventListener('DOMContentLoaded', function () {
  // বর্তমান পেজের URL পাথ নিন (যেমন: /pages/registration.html)
  const currentPath = window.location.pathname;

  // নেভিগেশন বারের সব লিঙ্ক খুঁজে বের করুন
  const links = document.querySelectorAll('.headRight ul li a');

  links.forEach((link) => {
    // লিঙ্কের href-এর সাথে বর্তমান URL পাথটি মিলিয়ে দেখুন
    // .endsWith() ব্যবহার করা হয় যাতে রিলেটিভ পাথ ঠিকমতো কাজ করে
    if (currentPath.endsWith(link.getAttribute('href'))) {
      // লিঙ্কটির প্যারেন্ট <li> ট্যাগে 'active' ক্লাসটি যোগ করুন
      link.parentNode.classList.add('active');
    }
  });
});

///////////////////////////////////////
////////////////////////////////////////
/////////////////////////////////////////

// আপনার যে লিঙ্কে রিডাইরেক্ট করতে চান
const REDIRECT_URL = 'https://c.tenor.com/j3MVp-l8upYAAAAC/tenor.gif';

function checkDevTools() {
  // DevTools ডক করা থাকলে Outer size, Inner size-এর চেয়ে বড় হবে
  const isDevToolsOpen =
    window.outerHeight - window.innerHeight > 150 || // উচ্চতার পার্থক্য
    window.outerWidth - window.innerWidth > 200; // প্রস্থের পার্থক্য

  if (isDevToolsOpen) {
    // যদি DevTools খোলা থাকে, তবে সরাসরি রিডাইরেক্ট করুন
    // replace() ব্যবহার করলে ব্রাউজার হিস্টোরিতে আগের পেজটি থাকবে না
    window.location.replace(REDIRECT_URL);
  }
}

// ১. উইন্ডোর আকারের পরিবর্তন মনিটর করুন (যখন কেউ DevTools খোলে বা বন্ধ করে)
window.addEventListener('resize', checkDevTools);

// ২. পেজ লোডের সময় বারবার চেক করার জন্য একটি ফাস্ট ইন্টারভাল ব্যবহার করুন
// (যেমন প্রতি 50 মিলিসেকেন্ডে)
setInterval(checkDevTools, 1000);

// ৩. পেজ লোডের সময় একবার চেক করুন
checkDevTools();

/////////////////////////////////////////
///////////////////////////////////////////
///////////////////////////////////////////

// আপনার যে লিঙ্কে রিডাইরেক্ট করতে চান (DevTools খোলা হলে)

// =======================================================
// কাস্টম মেনুর জন্য HTML উপাদান তৈরি (DOM Element Creation)
// =======================================================

const menu = document.createElement('div');
menu.id = 'custom-context-menu';
menu.style.cssText = `
    display: none;
    position: absolute;
    z-index: 9999;
    background-color: #fff;
    border: 1px solid #ccc;
    box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
    padding: 2px;
    min-width: 120px;
    border-radius: 4px;
`;

const reloadButton = document.createElement('button');
reloadButton.textContent = 'Reload 🔄';
reloadButton.style.cssText = `
    width: 100%;
    padding: 6px 10px;
    text-align: left;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 14px;
    color: #333;
`;

// হোভার ইফেক্ট যোগ করা
reloadButton.onmouseover = function () {
  this.style.backgroundColor = '#f0f0f0';
};
reloadButton.onmouseout = function () {
  this.style.backgroundColor = 'none';
};

menu.appendChild(reloadButton);
document.body.appendChild(menu); // মেনুটি বডিতে যোগ করা হলো

// =======================================================
// ফাংশন এবং ইভেন্ট লিসেনার সেটআপ
// =======================================================

function hideContextMenu() {
  menu.style.display = 'none';
}

// ১. রাইট-ক্লিক ব্লক এবং কাস্টম মেনু দেখানো
document.addEventListener('contextmenu', function (e) {
  e.preventDefault(); // ব্রাউজারের ডিফল্ট মেনু ব্লক করা

  // মাউসের অবস্থানে মেনু সেট করা
  menu.style.top = e.clientY + 'px';
  menu.style.left = e.clientX + 'px';
  menu.style.display = 'block';
});

// ২. মেনুর বাইরে ক্লিক করলে মেনু লুকানো
document.addEventListener('click', hideContextMenu);

// ৩. 'Reload' বাটনে ক্লিক করলে পেজ রিফ্রেশ করা
reloadButton.addEventListener('click', function () {
  window.location.reload(); // পেজ রিফ্রেশ
  hideContextMenu();
});

// =======================================================
// DevTools ডিটেকশন এবং রিডাইরেক্ট
// =======================================================

function checkDevTools() {
  // উইন্ডোর আকারের পার্থক্য দিয়ে DevTools খোলা কিনা তা দ্রুত চেক করা
  const isDevToolsOpen =
    window.outerHeight - window.innerHeight > 150 ||
    window.outerWidth - window.innerWidth > 200;

  if (isDevToolsOpen) {
    // কোনো দেরি না করে সরাসরি রিডাইরেক্ট
    window.location.replace(REDIRECT_URL);
  }
}

// উইন্ডোর আকারের পরিবর্তন মনিটর করা
window.addEventListener('resize', checkDevTools);

// দ্রুত এবং ঘন ঘন চেক করার জন্য ইন্টারভাল সেট করা
setInterval(checkDevTools, 50);

// পেজ লোডের সময় একবার চেক করা
checkDevTools();
