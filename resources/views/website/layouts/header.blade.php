<div class="h3-logo-row py-2">
    <div class="container">
        <div class="row align-items-center">
          <div class="col-md-2 col-sm-3 text-center">
            <img src="{{asset('images/uni-logo.png')}}" alt="MCRD Logo" width="120px" >
          </div>
          <div class="col-md-8 col-sm-6 text-center" style="font-family: 'Pyidaungsu', sans-serif;">
            <div class="department" style="font-size: 40px; color:hsl(180, 24%, 93%)">University of Computer Studies</div>
            {{-- <div class="department" style="font-size: 22px;"></div>
            <div class="department"></div> --}}
          </div>
          {{-- <div class="col-md-3 col-sm-3 text-center">
            <img src="{{asset('images/ssid_logo.png')}}" alt="SSID Logo" width="120px" class="rounded-circle">
          </div> --}}
        </div>
      </div>
      
  </div>
  <style>
   .department {
      position: relative;
      padding: 2px;
      font-weight: bold;
     
      margin-bottom: 5px; /* Margin bottom for spacing */
      font-family: 'Arial', sans-serif; /* Font family */
      font-size: 18px; /* Font size */
      color: #333333; /* Text color */
      text-align: center; /* Center text alignment */
    }
   
    .department:hover {
      transform: translateY(-5px); /* Example: Hover effect to lift div slightly */
    }
    .h3-logo-row {
      background-color: #5f88e2;
    }
   
  </style>