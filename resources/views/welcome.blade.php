<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title> خاندنا کارتان  </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Tesseract.js -->
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@2/dist/tesseract.min.js"></script>
</head>
<body class="bg-gradient-to-b from-blue-50 via-gray-100 to-white min-h-screen flex flex-col items-center justify-start p-4 font-sans">

    <div class="w-full max-w-md bg-white shadow-2xl rounded-2xl p-6 mt-6 border border-blue-100">
        <h1 class="text-2xl font-bold text-blue-800 text-center mb-4">📸 خاندنا کارتان    </h1>

        <!-- عرض الفيديو -->
        <div class="w-full mb-4">
            <video id="video" class="rounded-lg shadow-md w-full border border-gray-300" autoplay></video>
        </div>

        <!-- زر التقاط -->
        <button onclick="capture()"
            class="w-full bg-blue-600 hover:bg-blue-700 transition-all duration-200 text-white font-bold py-3 px-4 rounded-xl shadow mb-4">
            🎯   بگرە وێنەی
        </button>

        <!-- النتيجة -->
        <div id="output"
             class="bg-gray-50 border border-dashed border-gray-300 text-sm text-gray-700 rounded-lg px-4 py-3 whitespace-pre-wrap min-h-[80px]">
            ⬅️ ل ڤێرێ زانیاری دیار دبن پشتی تە وینە گرتی     ...
        </div>

        <!-- فورم الحفظ -->
        <form id="saveForm" method="POST" action="/save" class="mt-6 hidden">
            @csrf
            <input type="hidden" name="pin" id="pin">
            <input type="hidden" name="serial" id="serial">
            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-xl shadow">
                ✅ فرێکە ژبۆ ئێکسلی   
            </button>
        </form>
    </div>

    <canvas id="canvas" width="320" height="240" class="hidden"></canvas>

    <!-- سكريبت -->
    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const output = document.getElementById('output');

        // فتح الكاميرا الخلفية للجوال
        navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
            .then(stream => {
                video.srcObject = stream;
            }).catch(error => {
                output.innerText = "📵  ببورە کامیرە  ناڤەبیت: " + error.message;
            });

        function capture() {
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            const data = canvas.toDataURL('image/png');

            output.innerText = "⏳ نوکە یێ  پشکنینی ژبۆ زانیاریان دکەت ، خۆ  بگرە    ...";

            Tesseract.recognize(
                data,
                'eng',
                { logger: m => console.log(m) }
            ).then(({ data: { text } }) => {
                output.innerText = text;

                            // رقم الـ PIN: عادة 14 رقم
            const pinMatch = text.match(/\b\d{14}\b/);
            // رقم السيريال: بعد كلمة SN أو sn أو S/N مع نقطتين أو بدون
          const serialMatch = text.match(/sn[^0-9]*([0-9]{12})/i);

                if (pinMatch) {
                    document.getElementById('pin').value = pinMatch[0];
                }

                if (serialMatch) {
                    document.getElementById('serial').value = serialMatch[1];
                }

                if (pinMatch || serialMatch) {
                    document.getElementById('saveForm').classList.remove('hidden');
                } else {
                    output.innerText = "❌    چ زانیاری نەهاتن گرتن :\n- PIN = 14 ژمارە\n- Serial = پشتی SN بەردەوامی 12 ژمارە";
                    document.getElementById('saveForm').classList.add('hidden');
                }
            });
        }
    </script>
</body>
</html>
