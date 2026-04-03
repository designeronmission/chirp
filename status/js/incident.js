document.addEventListener('DOMContentLoaded', function(event) {
    var times = document.getElementsByClassName('timezone');
    for (i = 0; i < times.length; i++) { 
        times[i].innerText = convertTimestamp(times[i].dataset['timestamp']);
    }
})

function convertTimestamp(timestamp) {
    var d = new Date(timestamp * 1000);	// Convert the passed timestamp to milliseconds    
    return d.toLocaleTimeString('en-us', {
        month: 'short',
        day: 'numeric',
        hour: 'numeric',
        minute: '2-digit',
        timeZoneName: 'short'
    });
}
const urlParams = new URLSearchParams(window.location.search);
const myParam = urlParams.get('date');
// alert(myParam)
// document.getElementsByClassName('dta').innerHTML=myParam;
document.getElementById("dta").innerHTML =moment(myParam).format('dddd, MMMM Do YYYY') ;