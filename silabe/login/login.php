<?php
	header("Access-Control-Allow-Origin: *");
    require("../database/connection.php");
    require("../database/UserConnection.php");
    require("../model/User.php");
	
    if($_SERVER["REQUEST_METHOD"] == "POST")
	{
		if(empty($_POST['email'])&&empty($_POST['password']))
		{
			$json = file_get_contents('php://input');
			$obj = json_decode($json);
			GetUser(strip_tags($obj->useremail), strip_tags($obj->userpassword));
		}
		else
		{
			GetUser($_POST['email'], $_POST['password']);
		}
    }

    function GetUser($userEmail, $userPassword)
    {  
        try
        {
			$reponse = array();
			
			$userConnection = new UserConnection();
			
			$user = $userConnection->getUserByEmail($userEmail);
			
			if($user == null)
			{
				$reponse['message'] = "Données de connexion incorrectes";
			}
			else
			{
				if(password_verify($userPassword, $user->getPassword()))
				{
					$reponse['userId'] = $user->getId();
					$reponse['userGender'] = $user->getSex();
					
					$extraInfos = $userConnection->getUserExtraInfos($user->getId());
					$reponse['userVisibility'] = $extraInfos['Visibility'] ;
					$reponse['userPosition'] = $extraInfos['Position'] ;
					$reponse['userIdentified'] = $extraInfos['Identified'] ;
				}
				else
				{
					$reponse['message'] = "Données de connexion incorrectes";
				}
			}
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
        catch(Exception $e)
        {
			$reponse = array();
			$reponse['message'] = "Server error";
			echo json_encode($reponse, JSON_FORCE_OBJECT);
        }
    }
?>
