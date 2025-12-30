<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You - Nirala Trio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #37393bff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .thankyou-wrapper {
            max-width: 550px;
            width: 100%;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Success Animation */
        .success-animation {
            text-align: center;
            margin-bottom: 30px;
        }

        .success-circle {
            width: 120px;
            height: 120px;
            margin: 0 auto 25px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 20px 50px rgba(16, 185, 129, 0.3);
            position: relative;
            animation: scaleIn 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes scaleIn {
            0% {
                transform: scale(0) rotate(-180deg);
                opacity: 0;
            }
            100% {
                transform: scale(1) rotate(0);
                opacity: 1;
            }
        }

        .success-circle::before {
            content: '';
            position: absolute;
            width: 140px;
            height: 140px;
            border: 3px solid #10b981;
            border-radius: 50%;
            opacity: 0.2;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.2;
            }
            50% {
                transform: scale(1.1);
                opacity: 0;
            }
        }

        .checkmark {
            color: white;
            font-size: 50px;
            animation: checkDraw 0.5s 0.3s ease forwards;
            transform: scale(0);
        }

        @keyframes checkDraw {
            to {
                transform: scale(1);
            }
        }

        /* Card */
        .thankyou-card {
            background: white;
            border-radius: 24px;
            padding: 45px 40px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .thankyou-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .thankyou-subtitle {
            font-size: 1.1rem;
            color: #64748b;
            margin-bottom: 30px;
            font-weight: 400;
        }




        /* Button */
        .btn-home {
       background: linear-gradient(-45deg, #2d393d, #e7bd63, #2d393d, #e7bd63);
  background-size: auto;
  background-size: 400% 400%;
  animation: Gradient 3s ease infinite;
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            width: 100%;
            margin-bottom: 20px;
        }

        @keyframes Gradient {
  0% {
    background-position: 0 50%
  }

  50% {
    background-position: 100% 50%
  }

  100% {
    background-position: 0 50%
  }
}


        .btn-home i {
            margin-right: 8px;
        }

        /* Contact Section */
        .contact-section {
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }

        .contact-section p {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 12px;
        }

        .contact-links {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .contact-link {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #3b82f6;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .contact-link:hover {
            color: #2563eb;
            transform: translateX(3px);
        }

        .contact-link i {
            font-size: 1rem;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .thankyou-card {
                padding: 35px 25px;
            }

            .thankyou-title {
                font-size: 1.8rem;
            }

            .thankyou-subtitle {
                font-size: 1rem;
            }

            .success-circle {
                width: 100px;
                height: 100px;
            }

            .checkmark {
                font-size: 40px;
            }

            .contact-links {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="thankyou-wrapper">
        <!-- Success Animation -->
        <div class="success-animation">
            <div class="success-circle">
                <i class="fas fa-check checkmark"></i>
            </div>
        </div>

        <!-- Card -->
        <div class="thankyou-card">
            <h1 class="thankyou-title">Thank You!</h1>
            <p class="thankyou-subtitle">Your enquiry has been received successfully</p>
            <!-- Home Button -->
            <a href="/" class="btn-home">
                <i class="fas fa-home"></i>
                Back to Home
            </a>

            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>