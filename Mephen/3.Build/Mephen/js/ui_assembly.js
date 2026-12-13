$(document).ready(function()
{	
	/* Invoke current Year and add it at the copy right text. */
	document.getElementById("yearLabel").innerHTML = window.getCurrentYear();
});

/* This method returns the current year. */
function getCurrentYear() 
{
  var d = new Date();
  var n = d.getFullYear();
  return n;
}

function cancelAdminForm()
{
	location.replace("https://www.mephen.com");
}