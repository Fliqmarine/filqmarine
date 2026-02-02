<div>

{{--    {{ var_dump($this->mapPick) }}--}}
    <div id="map" style="height: 500px; width: 100%"></div>
    <script type="text/javascript">
        function initMap() {
            const myLatLng = { lat: 22.2734719, lng: 70.7512559 };
            const map = new google.maps.Map(document.getElementById("map"), {
                zoom: 5,
                center: myLatLng,
            });

            var locations = {{ Js::from($this->mapPick) }};

            var infowindow = new google.maps.InfoWindow();

            var marker, i;

            for (i = 0; i < locations.length; i++) {
                marker = new google.maps.Marker({
                    position: new google.maps.LatLng(locations[i]['lat'], locations[i]['lon']),
                    map: map
                });

                google.maps.event.addListener(marker, 'click', (function(marker, i) {
                    return function() {
                        infowindow.setContent(locations[i]['ship_name']);
                        infowindow.open(map, marker);
                    }
                })(marker, i));

            }
        }

        setTimeout( function () {
            window.initMap = initMap;
        }, 1000);

    </script>
    <script type="text/javascript"
            src="https://maps.google.com/maps/api/js?key=AIzaSyC_TPAOsY9LVjkQ8xSJPL0VvgEULfbFsew&callback=initMap" ></script>
</div>
