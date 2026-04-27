<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Đang Bảo Trì - TOTA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #fdfbf7; color: #3e2723; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">
    <div class="max-w-2xl w-full text-center space-y-8 animate-fade-in">
        <div class="flex justify-center">
            <div class="w-24 h-24 rounded-full bg-[#4a0e12] flex items-center justify-center shadow-2xl">
                <i class="fas fa-tools text-3xl text-[#d4af37]"></i>
            </div>
        </div>
        
        <div class="space-y-4">
            <h1 class="text-4xl md:text-5xl font-serif font-bold text-[#4a0e12]">Chúng tôi sẽ quay lại sớm!</h1>
            <p class="text-lg text-gray-600 max-w-md mx-auto">Website đang được bảo trì định kỳ để nâng cao trải nghiệm của bạn. Xin lỗi vì sự bất tiện này.</p>
        </div>

        <div class="p-8 bg-white rounded-3xl border border-[#d4af37]/20 shadow-sm inline-block">
            <p class="text-xs font-bold uppercase tracking-[0.3em] text-[#d4af37] mb-2">Dự kiến hoàn thành</p>
            <p class="text-xl font-medium">Trong vòng 2 giờ tới</p>
        </div>

        <div class="pt-8">
            <p class="text-sm text-gray-400 italic">Cảm ơn sự kiên nhẫn của bạn.</p>
            <div class="mt-4 flex justify-center gap-6">
                <a href="#" class="text-[#4a0e12] hover:text-[#d4af37] transition-colors"><i class="fab fa-facebook-f text-xl"></i></a>
                <a href="#" class="text-[#4a0e12] hover:text-[#d4af37] transition-colors"><i class="fab fa-instagram text-xl"></i></a>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fadeIn 1s ease-out forwards; }
    </style>
</body>
</html>
