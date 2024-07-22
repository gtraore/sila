<?php	
	class Connexion
	{   
		function RetounerConnexion()
		{
			try
			{
				$serverName = DB_SERVER;
				$databaseName = DB_DATABASE;
				$userName = DB_USERNAME;
				$password = DB_PASSWORD;
				
				$objetConnexion = new PDO("sqlsrv:Server=$serverName;Database=$databaseName" , $userName , $password);

				$objetConnexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

				//$objetConnexion->setAttribute(PDO::SQLSRV_ATTR_ENCODING, PDO::SQLSRV_ENCODING_UTF8);
				
				if (!$objetConnexion) {
					Logger::logError('Erreur de connexion à la base de données');
					echo "\nErreur de connexion à la base de données\n";
					print_r($objetConnexion->errorInfo());
				}
				
				return $objetConnexion;
			}
			catch(Exception $e)
			{
				Logger::logError('Caught exception: '.$e);
				echo "\nException occured\n";
				print_r($e->getMessage());
			}
		}
    }
?>