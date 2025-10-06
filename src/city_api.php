<!DOCTYPE html>
<html>
<head>
  <title>Indian Cities Search</title>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <style>
    body {
      font-family: sans-serif;
      margin: 20px;
    }
    #searchResults {
      margin-top: 10px;
      border: 1px solid #ccc;
      padding: 10px;
      min-height: 50px;
    }
    #loadingIndicator {
      display: none;
      margin-top: 10px;
    }
  </style>
</head>
<body>
  <h1>Indian Cities Search</h1>
  <input type="text" id="stateInput" placeholder="Enter state">
  <button id="citySearchButton">Search Cities</button>
  <div id="loadingIndicator">Loading...</div>
  <div id="searchResults"></div>

  <script>
    $(document).ready(function() {
      $('#citySearchButton').click(function() {
        let state = $('#stateInput').val();
        let results = $('#searchResults');
        let loadingIndicator = $('#loadingIndicator');

        results.empty(); // Clear previous results
        loadingIndicator.show(); // Show loading indicator

        $.ajax({
          url: 'https://indian-cities-api-nocbegfhqg.now.sh/cities', // Example API URL, may be outdated.
          type: 'GET',
          dataType: 'json',
          success: function(data) {
            loadingIndicator.hide(); // Hide loading indicator
            if (state) {
              let filteredCities = data.filter(city => city.state.toLowerCase() === state.toLowerCase());

              if (filteredCities.length > 0) {
                filteredCities.forEach(city => {
                  results.append(`<p>${city.name}, ${city.state}</p>`);
                });
              } else {
                results.append("<p>No cities found for that state.</p>");
              }
            } else {
              data.forEach(city => {
                results.append(`<p>${city.name}, ${city.state}</p>`);
              });
            }
          },
          error: function(jqXHR, textStatus, errorThrown) {
            loadingIndicator.hide(); // Hide loading indicator
            results.html(`<p>Error fetching data: ${textStatus}, ${errorThrown}</p>`);
            console.error("AJAX Error:", textStatus, errorThrown);
          }
        });
      });
    });
  </script>
</body>
</html>