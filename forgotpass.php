<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Form HTML Template</title>
     <link rel="stylesheet" href="home.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Centering content vertically */
        .section {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 140vh;
            background-image: url('../img/background.j');
            background-size: cover;
            background-position: center;
            background-color: #1a1918;
        }

        /* Form container */
        .booking-form {
    width: 100%;
    max-width: 1200px; /* Set a maximum width for the form */
    margin: 0 auto; /* Center the form horizontally */
    background-color: rgba(0, 0, 0, 0.6);
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
}

        /* Form header */
        .booking-form .form-header {
            text-align: center;
            margin-bottom: 30px;
        }

        /* Form header title */
        .booking-form .form-header h1 {
            font-size: 30px;
            text-transform: uppercase;
            color: #ffc001; /* Yellow color */
        }

        /* Form group */
        .booking-form .form-group {
            margin-bottom: 20px;
            display: grid;
            grid-template-columns: 1fr 1fr; /* Two columns */
            gap: 10px; /* Gap between columns */
        }

        /* Form label */
        .booking-form .form-label {
            font-size: 14px;
            color: rgb(239, 247, 247); /* White color */
            text-transform: uppercase;
        }

        /* Form input */
        .booking-form .form-control {
            width: 100%;
            height: 35px;
            padding: 20px;
            border: none;
            border-radius: 5px;
            background-color: rgba(12, 12, 12, 0.918); /* Semi-transparent white */
            color: rgba(243, 236, 236, 0.884); /* White color */
            font-size: 16px;

        }
        .form-group {
    margin-bottom: 20px;
}

.form-label {
    display: block; /* Display the labels as block elements */
    font-size: 14px;
    color: #fff; /* White color */
    text-transform: uppercase;
    margin-bottom: 5px; /* Add space below the labels */
}

/* Adjustments for form inputs */
.form-control {
    width: 100%;
    height: 35px;
    padding: 10px;
    border: 1px solid #fff; /* Thin white border */
    border-radius: 5px;
    background-color: rgba(255, 255, 255, 0.3); /* Lighter background */
    color: #fff; /* Text color */
    font-size: 16px;
    transition: background-color 0.3s ease, border-color 0.3s ease; /* Transition for background and border color */
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.3); /* Placeholder color */
}

.form-control:focus {
    outline: none;
    background-color: rgba(255, 255, 255, 0.3); /* Lighter background on focus */
    border-color: #ffc001; /* Change border color on focus */
}

        .submit-btn {
            width: 150px; /* Adjusted width */
            height: 40px; /* Adjusted height */
            max-width: 200px;
            background-color: #ffc001;
            border: none;
            border-radius: 5px;
            color: #101113;
            font-size: 16px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: #ffdb55;
        }

        /* Form input placeholder */
        .booking-form .form-control::placeholder {
            color: rgba(233, 241, 237, 0.911); /* Lighter white color */
        }

        /* Form input focus state */
        .booking-form .form-control:focus {
            outline: none;
            background-color: rgba(231, 235, 234, 0.65); /* Lighter semi-transparent white */
        }

        /* Submit button */
        .booking-form .submit-btn {
            width: 100%;
            height: 50px;
            background-color: #ffc001; /* Yellow color */
            border: none;
            border-radius: 5px;
            color: #101113; /* Dark color */
            font-size: 16px;
            text-transform: uppercase;
            cursor: pointer;
            transition: background-color 0.3s ease; /* Smooth transition */
        }
        
        /* Submit button hover state */
        .booking-form .submit-btn:hover {
            background-color: #ffdb55; /* Lighter yellow color */
        }

        /* Adjustments for hour, minute, and AM/PM selectors */
        .form-group.time-selectors {
            display: flex;
            align-items: center;
        }

        .form-group.time-selectors .form-group {
            margin-right: 10px;
        }

        .form-group.time-selectors .form-group:last-child {
            margin-right: 0;
        }



    </style>
</head>

<body>
    <header class="headers">
        <a herf="#" class="logo">Chris Holidays</a>
        <nav class="navbars">
            <a href="#">Home</a>
            <a href="#">Services</a>
            <a href="#">Enquiry</a>
            <a href="#">Booking</a>
            <a href="#">Customer login</a>

        </nav>
    </header>
    
    <div id="booking" class="section">
        <div class="section-center">
            <div class="container">
                <div class="row">
                    <div class="booking-form">
                        <div class="form-header">
                            <h1>Book Your Trips</h1>
                        </div>
                        <form>
                            <table>
                                <tr>
                                    <td>
                                    <span class="form-label">Name</span>
                                    </td>
                                    <td>
                                    <span class="form-label">Email</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                    <div class="form-group">
                             
                                <input class="form-control" type="text" placeholder="Enter your name">
    </div>
                                    </td>
                                    <td>
                                    <div class="form-group">
                                <input class="form-control" type="email" placeholder="Enter your email">
                            </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                    <span class="form-label">Phone</span>
                                    </td>
                                    <td>
                                    <span class="form-label">Permanent Address</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
    
                                    <div class="form-group">
                                
                                <input class="form-control" type="tel" placeholder="Enter your phone number">
                            </div>
                                    </td>
                                    <td>
                                    <div class="form-group">
                                
                                <input class="form-control" type="text" placeholder="Enter Your Permanent Address">
                            </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                    <span class="form-label">Street Address </span>
                                    </td>
                                    <td>
                                    <span class="form-label">Pickup Location</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                    <div class="form-group">
                                
                                <input class="form-control" type="text" placeholder="Enter Your street Address">
                            </div>
                                    </td>
                                    <td>
                                    <div class="form-group">
                                
                                <input class="form-control" type="text" placeholder="Enter Pickup Location">
                            </div>
                                    </td>
                                    <tr>
                                        <td>
                                        <span class="form-label">Destination</span>
                                        </td>
                                        <td>
                                        <span class="form-label">Trip Date</span>
                                        </td>
                                    </tr>
                                </tr>
                                <tr>
                                    <td>
                                    <div class="form-group">
                                
                                <input class="form-control" type="text" placeholder="Enter Your Destination">
                            </div>
                                    </td>
                                    <td>
                                    <div class="form-group">
                                
                                <input class="form-control" type="date" placeholder="Trip Date">
                            </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                    <span class="form-label">Pickup Time</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                    <div class="form-group">
                               
                              <input type="time" class="form-control" min="09:00" max="18:00" placeholder="Pickup Time">
                            </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                    <span class="form-label">Alternative Contact details on event date</span>
                                    </td>
                                    <td>
                                    <span class="form-label">Phone number</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                    <div class="form-group">
                               
                                <input class="form-control" type="text" placeholder="Enter Your name">
                            </div>
                                    </td>
                                    <td>
                                    <div class="form-group">
                             
                                <input class="form-control" type="tel" placeholder="Enter Your number">
                            </div>
                                    </td>
                                </tr>
                            </table>

                            
                        </form>
                        <div class="form-btn">
                                <button class="submit-btn">Book Now</button>
                            </div>
                    </div>
                    
                </div>
               
            </div>
            
        </div>
    </div>
    
</body>

</html>
