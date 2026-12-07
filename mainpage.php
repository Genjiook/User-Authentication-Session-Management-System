<?php
session_start();
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="mainpage.css" rel="stylesheet">
</head>

<body>

  <div id="full">
    <div id="container">


      <div id="column1">
        <div id="sticky">
          <div>
            <span class="par">Sign Up</span>
            <p class="para">Sign up with your simple details it will be cross checked by the adminstration</p>
          </div>

          <div id="div">
            <span class="par">Sign In </span>
            <p class="para">Sign in with your username and password</p>
          </div>
        </div>
      </div>

      <div id="column2">
        <div class="header">
          <div>
            <p>Mainpage</p>
          </div>
          <div><a id="link" href="login.php">Logout</a></div>
        </div>

        <div class="body">
          <h2>🌐 The Ever-Evolving World of Web Development</h2><br><br>

          Web development is one of the fastest-changing fields in technology. From simple static pages in the early days of the internet to today’s dynamic, data-driven web apps, the craft of building for the web has transformed dramatically.<br><br>

          <h3>1. What Is Web Development?</h3>

          At its core, web development is the process of creating and maintaining websites and web applications. It involves two main sides:<br><br>

          Front-end development focuses on what users see — the layout, colors, fonts, and interactive elements built with HTML, CSS, and JavaScript.<br><br>

          Back-end development powers what happens behind the scenes — databases, servers, and application logic written in languages like PHP, Python, Node.js, or Java.<br><br>

          When both are combined, you get full-stack development, where a developer handles both the user interface and the server logic.<br><br>

          <h3>2. The Rise of Modern Tools</h3>

          Today’s developers rely on powerful tools and frameworks that simplify complex tasks. React, Vue, and Angular dominate the front-end world, offering component-based architectures for faster development. On the server side, technologies like Express.js, Django, and Laravel make it easier to build secure and scalable APIs.<br><br>

          Version control systems like Git, package managers such as npm and Composer, and cloud platforms like AWS and Vercel have also become essential parts of a modern developer’s workflow.<br><br>

          <h3>3. The Importance of Responsive Design</h3>

          In a world where users access websites from phones, tablets, and desktops, responsive design is no longer optional — it’s a requirement. Developers use flexible layouts, CSS frameworks like Tailwind CSS or Bootstrap, and media queries to ensure that web experiences look and feel great on every screen size.<br><br>

          <h3>4. Web Performance and Accessibility</h3>

          Fast loading speeds and accessibility are at the heart of user experience. Optimization techniques like image compression, caching, and code minification improve performance, while accessibility practices — such as proper use of semantic HTML and ARIA labels — make the web inclusive for everyone.<br><br>

          <h3>5. The Future of Web Development</h3>

          The future points toward more AI-driven experiences, WebAssembly for near-native performance, and Progressive Web Apps (PWAs) that blur the line between websites and mobile apps. As technology advances, developers will continue to adapt and innovate, keeping the web an open and evolving space for creativity and communication.<br><br>

        </div>

        <div class="footer">
        </div>

      </div>

    </div>
  </div>
</body>

</html>