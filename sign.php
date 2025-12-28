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
            height: 130vh;
            background-image: url('../img/background.j');
            background-size: cover;
            background-position: center;
            background-color: #1a1918;
        }

        /* Form container */
        .booking-form {
    width: 100%;
    max-width: 1500px; /* Set a maximum width for the form */
    margin: 0 auto; /* Center the form horizontally */
    background-color: rgba(0, 0, 0, 0.6);
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
}

.form-group {
    margin-bottom: 20px;
}

.form-control {
    width: calc(100% - 20px); /* Adjusted width */
    height: 35px;
    padding: 10px;
    border: none;
    border-radius: 5px;
    background-color: rgba(255, 255, 255, 0.3);
    color: #fff;
    font-size: 16px;
    transition: background-color 0.3s ease;
}

.form-control::placeholder {
      color: rgba(233, 241, 237, 0.911);
}

.form-control:focus {
    outline: none;
    background-color: rgba(255, 255, 255, 0.3);
}

.submit-btn {
    width: 200px; /* Adjusted width */
    height: 40px; /* Adjusted height */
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

.time-selectors {
    display: flex;
    align-items: center;
    gap: 10px;
}

.select-arrow {
    margin-left: 10px;
}

.booking-form .form-header {
    text-align: center; /* Align the header to the center */
    margin-bottom: 30px;
}

.booking-form .form-header h1 {
    font-size: 30px;
    text-transform: uppercase;
    color: #ffc001;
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
                                    
                                <input class="form-control" type="text" placeholder="First Name">
                  
                                          </td>
                                          <td>
                                    
                                    <input class="form-control" type="text" placeholder="Last Name">
                      
                                              </td>
    </tr>
    <tr>
                                          <td>
                                <input class="form-control" type="email" placeholder="Email">
                                          </td>
                                          <td>
                                         
                                <input class="form-control" type="tel" placeholder="Phone Number">
                                        </td>
                                          <td>
    </tr>
    <tr
                          
                                <input class="form-control" type="text" placeholder="Pickup location/ZIP">
                           
                                          </td>
                                          <td>
                                    
                                <input class="form-control" type="text" placeholder="Destination Location/ZIP">
                        
                                          </td>
                                          <td>
                                          <div>
                              
                                   <font color= "white";> <span>Hour</span></font>
                                    <select class="form-control">
                                        <option>1</option>
                                        <option>2</option>
                                        <option>3</option>
                                        <option>4</option>
                                        <option>5</option>
                                        <option>6</option>
                                        <option>7</option>
                                        <option>8</option>
                                        <option>9</option>
                                        <option>10</option>
                                        <option>11</option>
                                        <option>12</option>
                                    </select>
                                    <span class="select-arrow"></span>
                                </div>
                                          </td>
                                          <td>
                                      
                                    <font color="white"><span>Min</span><font>
                                    <select class="form-control">
                                        <option>05</option>
                                        <option>10</option>
                                        <option>15</option>
                                        <option>20</option>
                                     
   <option>25</option>
                                        <option>30</option>
                                        <option>35</option>
                                        <option>40</option>
                                        <option>45</option>
                                        <option>50</option>
                                        <option>55</option>
                                   
                                    </select>
                                    <span class="select-arrow"></span>

                                          </td>
                                          <td>
                                      
                                    <font color="white"><span>AM/PM</span></font>
                                    <select class="form-control">
                                        <option>AM</option>
                                        <option>PM</option>
                                    </select>
                                    <span class="select-arrow"></span>
                               
                            
                           
                                          </td>
                                    </tr>
                              </table>
                              <div class="form-btn">
                                <button class="submit-btn">Book Now</button>
                            </div>
                           
                            
                           
                           
                                
                                
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
