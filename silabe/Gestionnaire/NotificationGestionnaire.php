<?php	
	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;
	 
	require_once '../vendor/autoload.php';
	
    class NotificationGestionnaire {
		
		public function envoyerEmail($destinataire, $sujet, $corps) {
			
			$succes = true;

			$mail = new PHPMailer(true);
			$mail->isSMTP();
			$mail->Host = MAIL_HOST;
			$mail->SMTPAuth = true;
			$mail->Username = MAIL_USERNAME;
			$mail->Password = MAIL_PASSWORD;
			$mail->SMTPSecure = 'tls';
			$mail->Port = 587;

			$mail->setFrom('info@groupescolairelesangelots.com', 'SILA');
			$mail->addAddress($destinataire, $destinataire);
			 
			$mail->isHTML(true);
			$mail->CharSet = 'UTF-8';
			
			$mail->AddEmbeddedImage(dirname(__FILE__).'/img/logo.png', 'Sila_logo');

			$message  = '<html lang="fr"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"><title>';
			$message .= 'Groupe scolaire Les Angelots';
			$message .= '</title><meta name="viewport" content="width=device-width, initial-scale=1.0"><style>body {font-family: "Calibri";}button {background-color: #e75b0f;border: none;color: white;padding: 5px;text-align: center;text-decoration: none;display: inline-block;margin: 1px 1px;border-radius: 7px;}</style></head><body width="100%"><center><img src="cid:Sila_logo" alt="Sila logo" width="75" style="display: block;"></center><table cellpadding="0" cellspacing="0" width="100%"><tbody><tr bgcolor="#0088cc" text-align><td><center><font color="white"><p style="font-size:14px">';
			$message .= $sujet;
			$message .= '</p></font></center></td></tr><tr><td><p style="font-size:12px">';
			$message .= $corps;
			$message .= '</p></td></tr><tr><td><center>';
			
			$message .= '<a href="https://sila.lesangelots.net/" target="_blank"><button>Se connecter</button></a>';
			
			$message .= '</center></td></tr></tbody></table></body></html>';
			 
			$mail->Subject = $sujet;
			$mail->Body = $message;
			 
			$mail->send();
			
			return $succes;
		}
		
		function genererCaracteresAleatoires($length, $add_dashes, $available_sets)
		{
			$sets = array();
			if(strpos($available_sets, 'l') !== false)
				$sets[] = 'abcdefghjkmnpqrstuvwxyz';
			if(strpos($available_sets, 'u') !== false)
				$sets[] = 'ABCDEFGHJKMNPQRSTUVWXYZ';
			if(strpos($available_sets, 'd') !== false)
				$sets[] = '123456789';
			if(strpos($available_sets, 's') !== false)
				$sets[] = '!@#$%&*?';
			$all = '';
			$str = '';
			foreach($sets as $set)
			{
				$str .= $set[array_rand(str_split($set))];
				$all .= $set;
			}
			$all = str_split($all);
			for($i = 0; $i < $length - count($sets); $i++)
				$str .= $all[array_rand($all)];
			$str = str_shuffle($str);
			if(!$add_dashes)
				return $str;
			$dash_len = floor(sqrt($length));
			$dash_str = '';
			while(strlen($str) > $dash_len)
			{
				$dash_str .= substr($str, 0, $dash_len) . '-';
				$str = substr($str, $dash_len);
			}
			$dash_str .= $str;
			return $dash_str;
		}
	}
?>
