
<?php

require_once "config/database.php";

$doctorResult = $conn->query(
    "SELECT id, name, specialty FROM doctors ORDER BY name ASC"
);

$doctors = [];

if ($doctorResult) {
    while ($row = $doctorResult->fetch_assoc()) {
        $doctors[] = $row;
    }
}

?>

<!DOCTYPE html>
<html>
<head>
<title>MEDCARE _Online health Care and appointment portal </title>
<link rel="stylesheet" href="style.css">
</head>
<body>
      <header>
           <h1>MEDCARE+</h1>
           <p>Online health Care and appointment portal</p>
           <nav>
           <a href="#home"> Home</a>
           <a href="#specialties">Specialties </a>
           <a href="#doctors"> Doctor</a>
           <a href="#about"> About</a>
           <a href="#appointment"> Appointment</a>
           <a href="#health-tips">Health_tips</a>
           <a href="#contact"> Contact</a>
</nav>
<hr>
</header>
<main>
<section id="home">
<h2>Welcome to our MEDCARE</h2>
<h3>Your health , our priority</h3>
<p> Welcome to MedCare, your online healthcare and appointment portal.
                Explore medical specialties, learn about doctors, and submit
                appointment requests from the comfort of your home</p>
<img src="image.jpg" alt="MedCare Healthcare">
<p>
<a href="#appointment">Book your appointment</a></p>
</section>

<section id="specialties" >
<h2>Our medical specialties</h2>
<p> Explore the different health care service on our portal</p>
<h3>1. cardiology</h3>
<p> Information about heart and cardiovascular health</p>
<h3>2. Neurology </h3>
<p> Information about Brain and nervous system </p>
<h3>3. General Medicine</h3>
<p> General health Conultation and checkup</P>
<h3>4. pediatrics</h3>
<p> Healthcare information for children. </p>
<h3>5. Orthopedics </h3>
<p>Healthare information about bones ,joints  </p>

<h3>6. Dentistry </h3>
<p> Information about teeth and oral health</p>

<h3>7. Opthalmology </h3>
<p>Information about eye and vision </p>

<h3>8. Dermatology </h3>
<p> Information about skin , hair , nail health</p>

</section>
<hr>

<section id="doctors">
<h2>Meet your doctors</h2>
<p>Explore our sample doctor profile and specialties </p>

<article>
<h3>Dr. Ahmad Khan</h3>
<img src="healthcare pro.jfif" alt="cardiology">
<p><strong>Specialties: </strong>Cardiology</p>
<p> <strong>Availabilities: </strong>Monday to Friday , 9Am to 1PM</p>
<a href="#appointment">Request appointment</a>
</article>

<article>
<h3>Dr. Sarah Ali </h3>
<img src="Doctor4.jfif" alt="General medicine" >
<p><strong>Speciality </strong>General medicine </p>
<p> <strong>Availabilities: </strong>Monday to Friday , 10Am to 2PM</p>
<a href="#appointment">Request appointment</a>
</article>

<article>
<h3>Dr. Usman Malik </h3>
<img src="doctor3.jfif" alt="Neurology" >
<p><strong>Speciality </strong> Neurology</p>
<p> <strong>Availabilities: </strong>Tuesday to Saturday , 11Am to 3PM</p>
<a href="#appointment">Request appointment</a>
</article>

<article>
<h3>Dr. Aeysha Noor </h3>
<img src="Doctor2.jfif" alt="Pediatrics" >
<p><strong>Speciality </strong> Pediatrics</p>
<p> <strong>Availabilities: </strong>Monday to Friday , 9Am to 12PM</p>
<a href="#appointment">Request appointment</a>
</article>

<article>
<h3>Dr. Bilal Hussain</h3>
<img src="doctor5.png" alt="Orthopedics">
<p><strong>Speciality </strong>Orthopedics </p>
<p> <strong>Availabilities: </strong>Monday to Friday , 2Pm to 5PM</p>
<a href="#appointment">Request appointment</a>
</article>

<article>
<h3>Dr. Hina Fatima </h3>
<img src="d6.jpg" alt="Dermatology" >
<p><strong>Speciality </strong>Dermatology </p>
<p> <strong>Availabilities: </strong>Wednesday to Friday , 9Am to 1AM</p>
<a href="#appointment">Request appointment</a>
</article>
</section>


<hr>
<section id="about">
<h2>About Medcare</h2>
<p>
Medcare is  web base healthcare portal  design to explore health care service easier , Vistitor can learn about doctor , medical spacialities and submit appointment request through a simple website .
 </p>

<img src="Care teamwork and compassion.jfif" alt="Orthopedic">

<h3> Our Main Feature</h3>
<ul>
   <li>Doctor profile and specialities</li>
<li>Olnlinr appointment request form</li>
<li>Doctor availability information</li>
<li>Basic healthcare information</li>
<li>Easy website navigation</li>
<li>Access from computer and Mobile</li>
</ul>
</section>
<hr>
<section id="appointment">
<h2>Book an appointment</h2>
<p>Complete this form to provide your prefer appointment details </p>
<form action="appointments/save.php" method="POST">


<p>
<label for="name">Full Name:</label>
<input type="text" id="name" name="name" placeholder="Enter your Full Name" required>
</p>

<p>
<label for="email">Email Address:</label>
<input type="email" id="email" name="email" placeholder="Enter your email" required>
</p>

<p>
<label for="phone">Phone Number:</label>
<input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>
</p>
<p>
<label for="age">Age:</label>
<input type="number" id="age" name="age"  min="1" max="120">
</p>
<p>
<label for="department">Medical Speciality:</label><br>
<select id="department" name="department" required>
<option value="">Select a Speciality </option>
<option value="General Medicine">General Medicine </option>
<option value="Cardiology">Cardiology </option>
<option value="Neurology">Neurology </option>
<option value="Pediatrics">Pediatrics </option>
<option value="Orthopedics">Orthopedics </option>
<option value="Dentistry">Dentistry </option>
<option value="Opthamology"> Opthamology</option>
<option value="Dermatology">Dermatology </option>

</select>
</p>

<p>

<label for="doctor">Preferred Doctor:</label><br>

<select id="doctor" name="doctor" required>

    <option value="">Select a Doctor</option>

    <?php foreach ($doctors as $doctor): ?>

        <option
            value="<?= htmlspecialchars($doctor["name"]) ?>"
            data-specialty="<?= htmlspecialchars($doctor["specialty"]) ?>"
        >
            <?= htmlspecialchars($doctor["name"]) ?>
            - <?= htmlspecialchars($doctor["specialty"]) ?>
        </option>

    <?php endforeach; ?>

</select>

</p>

<p>
<label for="date">Pereferred appointment date:</label><br>
<input type="date" id="date" name="date" required>
</p>

<p>
<label for="time">Pereferred appointment time:</label><br>
<select id="time" name="time" required>
<option value=" ">Select a time </option>
<option>9 AM </option>
<option>10 AM </option>
<option>11 AM </option>
<option>12 PM  </option>
<option>01 PM </option>
<option>02 PM</option>
<option>03 PM</option>
<option>04 PM </option>
</select>
</p>

<p>
<label for="Reason">Reason for appointment:</label><br>
<textarea id="reason" name="reason" rows="5" cols="35" Placeholder="Enter your reason here"></textarea>
</p>

<button type="submit">Submit appointment request</button>
<button type="reset" > Clear Form</button>
</form>



</section>
<hr>

<section id="health-tips">
<h2>Basc healthcare tips</h2>
<article>
<h3>stay hydratics</h3>
<p>Drink enough water throught the day according to your need</p>
</article>

<article>
<h3>Eat balanced meals </h3>
<p>Include fruit ,vegetables , whole grain , and protein In your diet  </p>
</article>

<article>
<h3>Stay physically active </h3>
<p>Regular physically activity and adepuate sleep support general well-being </p>
</article>

<article>
<h3>Get regular Checkup </h3>
<p>Regular healthcare checkup can you health discus and concern with qualified professional </p>
</article>
<p>These tips are for general awernes and donot replace professional advice </p>
</section>
<hr>

<section id="contact">
<h2>Contact US</h2>
<p>Have Question about MedCare Portal? use the Contact detail below</p>

<p><strong>Email:</strong>Inft78.85@gmail.com</p>
<p><strong>Phone:</strong>03131731947</p>
<p><strong>Location:</strong>Muzfargarh</p>

<p>
<a href="#home" >Back to top</a>
</p>
</section>
</main>

<script>

const department = document.getElementById("department");
const doctorSelect = document.getElementById("doctor");

function filterDoctors() {

    const selectedSpecialty = department.value;

    doctorSelect.value = "";

    Array.from(doctorSelect.options).forEach(option => {

        if (option.value === "") {
            option.hidden = false;
            return;
        }

        const specialty = option.dataset.specialty;

        option.hidden =
            selectedSpecialty !== "" &&
            specialty !== selectedSpecialty;

    });
}

department.addEventListener("change", filterDoctors);

filterDoctors();

</script>

</body>
</html>






