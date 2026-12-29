<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex">
	<title>Jesus Peralta - Portfolio Fullstack Web Developer & Desing</title>
</head>
<style type="text/css">
	@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@700&family=Open+Sans&display=swap');

	body{margin: 0px;text-align: center;font-family: Arial,sans-serif;}
	a{text-decoration: none !important;color: darkblue;}
	#contenedor{width: 100%;max-width: 1250px;display: inline-block;}

	.resultado{background-color: white;border-radius: 8px;width: 100%;display: inline-block;max-width: 400px;margin: 8px;}
	.titulo{font-family: 'Montserrat';color: white;font-size: 20px;text-align: center;border-radius: 8px;background-color: #162B41;max-width: 300px;display: inline-table;}
	.res{background-color: #e0eeff;border-radius: 10px;border-collapse: collapse;}
	.description{text-align: left;}
	.linkedin{position: absolute;background-color: #0967c2;border-radius: 8px;width: 25px;border: solid 2px white;}
	#header{background-color: #024997;}
</style>
<body>

<div id="header">
		<table border="0" width="100%" style="max-width: 350px;display: inline-table;color: white;">
			<tr>
				<td width="25%">
					<a class="linkedin" href="https://www.linkedin.com/in/jes%C3%BAs-peralta-a740a5159/" target="blank_">
						<img alt="Linkedin" src="img/linkedin.svg" width="20" height="20">
					</a>

					<img width="100" loading="lazy" alt="Omnibus de México" src="img/perfil.jpg?2" style="border-radius: 100px;border: solid;">
				</td>
				<td width="75%">
					<table border="0" width="100%" style="text-align: left;padding: 0px 10px;">
						<tr>
							<td><div style="font-size: 20px;font-family: 'Montserrat';padding: 10px 0px;">Jesús Peralta Arias</div></td>
						</tr>
						<tr>
							<td><div style="font-size:15px;">Full Stack Developer &</div><div>Visual Comunicator</div></td>
						</tr>
						<tr>
							<td><div style="font-size:12px;">CDMX / Mexico City</div></td>
						</tr>
						<tr height="10">
							<td></td>
						</tr>
					</table>
				</td>
			</tr>
		</table>
</div>

	<div id="contenedor">

	<hr style="border: 2px solid #d62a2f;">
	<table style="display: inline-table;text-align: center;margin-bottom: 30px;">
    <tbody>
        <tr>
        <td><div id="resultados" style="font-weight: bold;font-family: 'Montserrat';font-size: 20px;">Design Portfolio</div></td>
    </tr>
    <tr>
        <td><div id="descripcion" class="desc" style="color: gray;font-size: 14px;">All sections have downloads</div></td>
    </tr>
	</tbody>
	</table>

		<div id="cont" style="margin-bottom: 50px;text-align: center;"> </div>

	</div>

<script type="text/javascript">

let sitios = 
[
{ 
  nombre:"Sales box design mockup (Omnibus de México)", 
  url: "/portfolio/designerPortfolio/odm/odm.pdf", 
  img:"odm_" , 
  text:"Corporate PDF showing the UI design and subsequent development of the new sales panel for the odm.com.mx website, both desktop and mobile. The company specializes in selling bus tickets throughout the north, northeast, and Pacific regions of the country."
},{ nombre:"Nascar + FireAde - Advertising Banner Design", 
  url: "https://mega.nz/folder/euJ0zBwT#0WKliOO3PHq8O5j3sMIMgg", 
  img:"nascar" , 
  text:"Fire extinguisher company FireAde is advertising at one of the events organized by NASCAR with the following collection of advertising banners associating both brands."
},{ 
  nombre:"Menu design for a themed restaurant", 
  url: "https://mega.nz/folder/iyw0DDDI#zBGmPUG2iXCzz3wr75O80g", 
  img:"kows" , 
  text:"The restaurant-bar themed after the popular social media brand *Cows* requested two menus inspired by its characters."
},{ 
  nombre:"New labeling for Arconte brand products", 
  url: "https://mega.nz/folder/yqwiFRrD#SVEfOhsTCH_dm-xM7c9fAQ", 
  img:"arconte" , 
  text:"The Mexican bottled sauce company requested a redesign of its labels to comply with the new national labeling standard."
},{ 
  nombre:"Color design for new units of the fire extinguisher company", 
  url: "https://mega.nz/folder/uvRQmRLJ#1o931fZ6jDXgbNCYRRPXnw", 
  img:"fireAde" , 
  text:"The fire extinguisher company requested a color scheme for its new units themed on its brand colors."
},{ 
  nombre:"Industrial and safety signage from the Win company", 
  url: "https://mega.nz/folder/Snw1TLzJ#VlvBCkzy5RA4gfMkDFsaOw", 
  img:"win" , 
  text:"The high-quality raw materials company requested two proposals for industrial and safety signage at its facilities."
}
];


let html = '';

for (var i = 0; i < sitios.length; i++) {
	let nom = sitios[i].nombre;
	let url = sitios[i].url;
	let img = sitios[i].img;
	let text = sitios[i].text;

	html += `<div id="cont" class="resultado valido" idnt="208" style="cursor:pointer;">
	<a href="${url}" target="_blank">
	<table class="res" width="100%" border="0">
                                              <tbody><tr>
                                                <td width="10%">
                                                 
                                                        <img width="100%" loading="lazy" data-orig-src="img/${img}.jpg?2" class="miniatura" alt="${nom}" src="img/${img}.jpg?2" style="border-radius: 10px 10px 0px 0px;position: relative;max-width:400px;"> 
                                                    
                                                </td>
                                              </tr>
                                              <tr>
                                                <td align="left">

                                                    <table border="0" width="100%" style="position:relative;height:170px;">
                                                        <tbody><tr>
                                                            
                                                            <td valign="top" style="text-align:center;">
                                                                        <div class="notranslate titulo" title="${nom}" style="padding: 6px;">${nom}</div>

                                                                <table border="0" style="width: 100%;">
                                                                    <tbody><tr>
                                                                        <td width="70%">
                                                                            
                                                                        </td>
                                                                        
                                                                    </tr>
                                                                    </tbody>
                                                                </table>

                                                                        <div class="description" title="45 important singers of the time gathered to contribute to the fight against hunger in Africa" style="font-family: Arial;color: black;font-size: 13px;padding: 6px;">${text}</div>
                                                                    
                                                                

                                                            </td>
                                                        </tr>
                                                    </tbody></table>

                                                </td>
                                              </tr>                                              
                                            </tbody></table></a></div>`;

}

document.getElementById('cont').innerHTML = html;

</script>
	
<div style="background-color: black;color: white;text-align: center; padding:15px;">
	<table border="0" style="width: 100%;padding: 10px;">
		<tbody><tr>
			<td> Jesús Peralta Arias | Mexico City | 2025 </td>
		</tr>
	</tbody></table>
</div>
</body>
</html>































