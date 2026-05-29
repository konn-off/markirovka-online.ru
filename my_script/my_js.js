//дожидаемся полной загрузки страницы
window.onload = function () { 
	
	
	
}


$(document).ready(function(){	
	
	function getCookieName(name) {
		let cookie = document.cookie;
		let search = name + "=";
		let result = "";
		let offset = end = 0;

		if (cookie.length > 0) {
			offset = cookie.indexOf(search);
			if (offset !== -1) {
				offset += search.length;
				end = cookie.indexOf(";", offset)
				if (end === -1) {
					end = cookie.length;
				}
				result = unescape(cookie.substring(offset, end));
			}
		}

		return result;
	}
	
	function set_cookie ( name, value, expires_year, expires_month, expires_day, path, domain, secure ) {
	  var cookie_string = name + "=" + escape ( value );
	
	  if ( expires_year ) {
		var expires = new Date ( expires_year, expires_month, expires_day );
		cookie_string += "; expires=" + expires.toGMTString();
	  }
	
	  if ( path )
		cookie_string += "; path=" + escape ( path );
	
	  if ( domain )
		cookie_string += "; domain=" + escape ( domain );
	
	  if ( secure )
		cookie_string += "; secure";
	
	  document.cookie = cookie_string;    
	}

	function delete_cookie ( cookie_name ) {
	  var cookie_date = new Date ( );  //Ткущая дата и время
	  cookie_date.setTime ( cookie_date.getTime() - 10000 );
	  document.cookie = cookie_name += "=; expires=" + cookie_date.toGMTString();
	  //document.location.reload( );
	}

	function getCookie(name) {
		const cookies = document.cookie.split(';');
		for (let i = 0; i < cookies.length; i++) {
			let cookie = cookies[i].trim();
			if (cookie.startsWith(name + '=')) {
				return decodeURIComponent(cookie.substring(name.length + 1)); // Декодируем значение
			}
		}
		return null; // Если cookie не найдено
	}
	
	
	function get_clientID(){
		var yclid;
		ym('97574764', 'getClientID', function(clientID) { 
			yclid = clientID;
		});
		return yclid;
	}
	
	
		
		

	
	/*ym(87597554, 'getClientID', function(clientID) {
		$('.input_yclid').val(clientID);
	});*/
	//var YMClientID = yaCounter87597554.getClientID();
	
	
	
	/*// Сохраняем визит с сайта в mysql 21.11.23г
	setTimeout(() => {		
		$.post("https://unikod.org/my_scripts/visit.php", { roistat: getCookieName('roistat_visit'), metrika: $('.input_yclid').val(), url: window.location.href, visit:0 } );
}, 5000);
	*/
	
	
	
	
	
//console.log(window.location.pathname);	
	
if(window.location.pathname === '/land/' || window.location.pathname === '/land2/'){
	document.querySelector('.main-navigation').style.display='none';
	document.getElementById('block-13').style.display='none';
}	
	
	

	
	

	
function input_hidden_val() {
	var searchParams = new URLSearchParams(document.location.search);
	$('.input_utm_medium').val(searchParams.get("utm_medium"));
	$('.input_utm_term').val(searchParams.get("utm_term"));
	$('.input_utm_content').val(searchParams.get("utm_content"));
	$('.input_utm_campaign').val(searchParams.get("utm_campaign"));
	$('.input_utm_source').val(searchParams.get("utm_source"));
	var partnerId = ''
	if(searchParams.get("us")){
		partnerId = searchParams.get("us");
	}else{
		if(getCookie('partnerId')){
			partnerId = getCookie('partnerId');
		}
	}

	
	$('.input_partner_id').val(partnerId);
	//Добавляем URL_referrer во все формы
	$('.input_referrer_url').val(document.referrer);
	//Добавляем URL_страницы во все формы
	$('.input_url').val(window.location.hostname + window.location.pathname);
	//var yclid = get_clientID();
	//$('.input_yclid').val(yclid);
}
	

setTimeout(input_hidden_val, 2000);

	

$('.but_close_block_rekvizit').on('click', function(){
	$('.blog_new_rekvizit').fadeOut();
});

$('#but_new_rekvizit').on('click', function(el){
	el.preventDefault();
	$('.blog_new_rekvizit').fadeIn();
});

	



	/*document.addEventListener( 'wpcf7mailsent', function( event ) {
		if ( '5' == event.detail.contactFormId ) {
			ym(87597554,'reachGoal','lead'); // YM unikod
			//ym(71240389,'reachGoal','lead'); // YM ean13kod
			_tmr.push({ id: '3255744', type: 'reachGoal', goal: 'lead', userid: 'UserID'  });
		}	
	}, false );*/
	
	

	
	
	

	
	
	
	
	
	
	


	
	
	
	

	

	
	

	
	

	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
	
});