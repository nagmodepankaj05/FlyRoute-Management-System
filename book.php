<?php include 'config.php'; 
$success = $error = '';
if ($_POST && !empty($_POST['ajax'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $destination = trim($_POST['destination'] ?? '');
    $message = trim($_POST['message']);
    
    // Validation
    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        echo json_encode(['status' => 'error', 'msg' => 'Please fill all required fields!']);
        exit;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'msg' => 'Please enter a valid email!']);
        exit;
    }
    
    $sql = "INSERT INTO inquiries (name, email, phone, travel_destination, message, type) VALUES (?, ?, ?, ?, ?, 'book')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $email, $phone, $destination, $message);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'msg' => '✅ Successfully Booked! We will contact you soon.']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Booking error! Please try again.']);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book Trip - Skywings</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .book-section { max-width: 600px; margin: 0 auto; padding: 40px 20px; }
        .sectionheader { text-align: center; color: white; font-size: 2.5rem; margin-bottom: 2rem; text-shadow: 0 2px 10px rgba(0,0,0,0.3); }
        .book-form { background: rgba(255,255,255,0.95); backdrop-filter: blur(20px); padding: 2.5rem; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); position: relative; overflow: hidden; }
        .book-form::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #ff6b6b, #4ecdc4, #45b7d1, #f9ca24, #ff9ff3); }
        .form-row { display: flex; gap: 1.2rem; margin-bottom: 1.8rem; }
        .form-row .form-group { flex: 1; }
        .form-group { position: relative; margin-bottom: 0; }
        .form-group input, .form-group textarea { width: 100%; padding: 16px 20px; border: 2px solid #e8ecf4; border-radius: 14px; font-size: 16px; transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); background: #fafbff; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: #4ecdc4; box-shadow: 0 0 0 4px rgba(78,205,196,0.2); transform: translateY(-4px) scale(1.02); background: white; }
        .form-group textarea { resize: vertical; min-height: 140px; font-family: inherit; }
        .btn { background: linear-gradient(45deg, #4ecdc4, #44a08d); color: white; padding: 18px 40px; border: none; border-radius: 14px; font-size: 18px; font-weight: 700; cursor: pointer; width: 100%; transition: all 0.4s ease; position: relative; overflow: hidden; text-transform: uppercase; letter-spacing: 1px; box-shadow: 0 10px 30px rgba(78,205,196,0.4); }
        .btn:hover:not(:disabled) { transform: translateY(-5px) scale(1.05); box-shadow: 0 20px 40px rgba(78,205,196,0.6); }
        .btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; background: #95a5a6; }
        .alert { padding: 18px 24px; border-radius: 14px; text-align: center; margin-bottom: 1.5rem; font-weight: 700; font-size: 16px; display: none; animation: slideInUp 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55); box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .alert.success { background: linear-gradient(45deg, #56ab2f, #a8e6cf); color: white; border: 2px solid #56ab2f; }
        .alert.error { background: linear-gradient(45deg, #ff6b6b, #ff8e8e); color: white; border: 2px solid #ff4757; }
        .loading { display: none; text-align: center; color: #4ecdc4; font-size: 18px; font-weight: 600; margin: 1.5rem 0; padding: 15px; background: rgba(78,205,196,0.1); border-radius: 12px; border: 2px dashed #4ecdc4; animation: pulse 1.5s infinite; }
        @keyframes slideInUp { 0% { opacity: 0; transform: translateY(30px) scale(0.9); } 100% { opacity: 1; transform: translateY(0) scale(1); } }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.7; } }
        @media (max-width: 768px) { .form-row { flex-direction: column; gap: 1rem; } .sectionheader { font-size: 2rem; } .book-form { padding: 2rem 1.5rem; margin: 0 10px; } }
        .success-full { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(86,171,47,0.95); backdrop-filter: blur(20px); z-index: 9999; justify-content: center; align-items: center; flex-direction: column; text-align: center; padding: 2rem; color: white; animation: zoomIn 0.6s ease; }
        .success-full.show { display: flex; }
        .success-icon { font-size: 80px; margin-bottom: 1.5rem; animation: bounce 1s infinite; filter: drop-shadow(0 0 20px rgba(255,255,255,0.5)); }
        .success-title { font-size: 2.5rem; font-weight: 800; margin-bottom: 1rem; text-shadow: 0 2px 10px rgba(0,0,0,0.3); }
        .success-text { font-size: 1.3rem; margin-bottom: 2rem; max-width: 500px; line-height: 1.5; }
        .close-success { background: rgba(255,255,255,0.2); color: white; border: 2px solid white; padding: 12px 30px; border-radius: 50px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; backdrop-filter: blur(10px); }
        .close-success:hover { background: white; color: #56ab2f; transform: scale(1.05); }
        @keyframes zoomIn { 0% { opacity: 0; transform: scale(0.5); } 100% { opacity: 1; transform: scale(1); } }
        @keyframes bounce { 0%, 20%, 50%, 80%, 100% { transform: translateY(0); } 40% { transform: translateY(-10px); } 60% { transform: translateY(-5px); } }
    </style>
</head>
<body>
    <section class="sectioncontainer book-section">
        <h2 class="sectionheader">✈️ Book Your Dream Trip</h2>
        <div id="alertBox"></div>
        
        <form id="bookForm" class="book-form">
            <div class="form-row">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Full Name *" required maxlength="50">
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email *" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <input type="tel" name="phone" placeholder="Phone Number *" required maxlength="15">
                </div>
                <div class="form-group">
                    <input type="text" name="destination" placeholder="Destination (e.g. Goa, Maldives)">
                </div>
            </div>
            <div class="form-group">
                <textarea name="message" placeholder="Trip Details (Dates, Preferences, No. of People)" rows="5" required maxlength="500"></textarea>
            </div>
            
            <div id="loading" class="loading">📤 Processing your booking...</div>
            <button type="submit" class="btn" id="bookBtn">
                <span>🚀 Book Now</span>
            </button>
        </form>
    </section>

    <!-- Full Screen Success Modal -->
    <div id="successModal" class="success-full">
        <i class="ri-check-double-line success-icon"></i>
        <div class="success-title">✅ Successfully Booked!</div>
        <div class="success-text">Your trip booking request has been successfully submitted. Our team will contact you within 24 hours.</div>
        <button class="close-success" onclick="closeSuccess()">Book Another Trip</button>
    </div>

    <script>
        const form = document.getElementById('bookForm');
        const bookBtn = document.getElementById('bookBtn');
        const loading = document.getElementById('loading');
        const alertBox = document.getElementById('alertBox');
        const successModal = document.getElementById('successModal');

        form.onsubmit = function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            formData.append('ajax', '1');
            
            // Loading start
            bookBtn.disabled = true;
            bookBtn.querySelector('span').innerHTML = '⏳ Booking...';
            loading.style.display = 'block';
            alertBox.innerHTML = '';
            
            fetch('', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                loading.style.display = 'none';
                bookBtn.disabled = false;
                bookBtn.querySelector('span').innerHTML = '🚀 Book Now';
                
                if (data.status === 'success') {
                    // Only show SUCCESS!
                    successModal.classList.add('show');
                    form.reset();
                } else {
                    showAlert(data.msg, 'error');
                }
            })
            .catch(() => {
                loading.style.display = 'none';
                bookBtn.disabled = false;
                bookBtn.querySelector('span').innerHTML = '🚀 Book Now';
                showAlert('Network error! Please try again.', 'error');
            });
        };

        function showAlert(msg, type) {
            const alert = document.createElement('div');
            alert.className = `alert ${type}`;
            alert.textContent = msg;
            alert.style.display = 'block';
            alertBox.appendChild(alert);
            setTimeout(() => alert.remove(), 5000);
        }

        function closeSuccess() {
            successModal.classList.remove('show');
        }

        // Input focus animations
        document.querySelectorAll('input, textarea').forEach(input => {
            input.onfocus = () => input.parentNode.style.transform = 'translateY(-4px)';
            input.onblur = () => input.value || (input.parentNode.style.transform = 'none');
        });
    </script>
</body>
</html>
