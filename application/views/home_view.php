<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Grid Area Example</title>
<style>
  body {
    font-family: Arial, sans-serif;
  }

  h2 {
    margin-top: 40px;
  }

  .grid-lines {
    display: grid;
    grid-template-columns: 100px 100px 100px;
    grid-template-rows: 50px 50px 50px;
    gap: 5px;
    margin-bottom: 0px;
  }

  .grid-lines div {
    background-color: #4CAF50;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
  }


  .grid-named {
    display: grid;
    width: 100vw;
    height: 100vh;
    grid-template-columns: 240px 1fr;
    grid-template-rows: 80px 1fr 80px;
    gap: 5px;
    grid-template-areas:
      "header header"
      "sidebar main"
      "bottom bottom"
      
      ;
  }

  .header {
    grid-area: header;
    background-color: #2196F3;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .sidebar {
    grid-area: sidebar;
    background-color: #FF5722;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .main {
    grid-area: main;
    background-color: #9C27B0;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .bottom {
    grid-area: bottom;
    background-color: #607D8B;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .box {
    max-width: 250px;
    height: 100px;
    background: #4caf50;
    border-radius: 20px;
    }
</style>
</head>
<body>


<div class="grid-named">
  <div class="header">Header</div>
  <div class="sidebar">Sidebar</div>
  <div class="bottom">Bottom Area</div>
  <div class="main">
    <div class="box">
      <h1>Main Content Area</h1>
    </div>
  </div>
</div>

</body>
</html>
