<?php
	/**
	 * Fonction de connexion
	 */
	public static function connect_user()
	{
		//On vérifie l'existance d'une session
        if($this->session->userdata('users') != null )
        {
            //Méssage de retour
			$this->session->set_flashdata("noconnect", "Une session est déjà ouverte sur ce client web");
			redirect('login?redirect='.current_url(),'location');
        }
		
		//Données du formulaire
		$UserId = $this->input->post('user');
		$pwd = $this->input->post('userPass');
		
		/******************* Recherche dans l'annuaire d'ENEO (Acituve directory) ******************/
		// Connexion au serveur
		$server = "ldap://10.250.90.8"; //"camlight.cm"; //"10.250.90.207";
		$port = '389';
		$connexion_serveur = ldap_connect($server, $port);
		if(!$connexion_serveur)
		{
			//Méssage de retour
			$this->session->set_flashdata("connectError", "Erreur de connexion au serveur");
			redirect('login/?redirect='.current_url(),'location');
		}
		
		if($connexion_serveur)
		{
			ldap_set_option($connexion_serveur, LDAP_OPT_PROTOCOL_VERSION, 3);
			ldap_set_option($connexion_serveur, LDAP_OPT_REFERRALS, 0);
			
			$userDn = trim($UserId)."@camlight.cm";
			$userPw = $pwd;
			
			//Connexion identifiée au serveur
			$result = ldap_bind($connexion_serveur,$userDn,$userPw); 
			
			if(!$result)
			{
				ldap_close($connexion_serveur);
				//Méssage de retour
				$this->session->set_flashdata("connectError", "Tentative de connexion échoué : Nom utilisateur ou mot de passe incorrect");
				redirect('login/?redirect='.current_url(),'location');
			}
			else
			{
				//Récupération des informations personnel de l'utilisateur
				//Definition du compte AD à chercher
				$samaccount = $UserId;
				$dn = "OU=Guests,OU=Cameroon,Dc=camlight,DC=cm";  //nom du domaine de recherche
				$filter = "(&(objectCategory=person)(objectclass=user)(sAMAccountName=$samaccount))";
				$attr = array("mail","givenname","sn"); //attributs à récuperer
				$results = ldap_search($connexion_serveur, $dn, $filter, $attr);
				
				$display = ldap_get_entries($connexion_serveur, $results);
				
				if($display["count"] == 0) 
				{ 
					$dn = "OU=Eneo People,OU=People,OU=Cameroon,Dc=camlight,DC=cm";  //nom du domaine de recherche
					$results = ldap_search($connexion_serveur, $dn, $filter, $attr);
				
					$display = ldap_get_entries($connexion_serveur, $results);
					
					if($display["count"] == 0) 
					{
						//Méssage de retour
						$this->session->set_flashdata("connectError", "Votre compte n'est pas valide dans l'annuaire de l'entreprise ENEO");
						redirect('login/?redirect='.current_url(),'location');
					}
				}
				
				//On vérifie si le compte existe déjà
				$key = 'name_user';
				$val_key = $UserId;
				$userCheck = $this->User_model->user_plus($key, $val_key);
				
				if(isset($userCheck) && !empty($userCheck)) 
				{
					//Vérification de compte utilisateur
					$key = 'utilisateur';
					$val_key = $userCheck[0]->id_user;
					$compteCheck = $this->User_model->compte_utilisateur($key, $val_key);
					
					if (isset($compteCheck) && !empty($compteCheck)) 
					{
						if ($compteCheck[0]->statut_compte == 1) 
						{
							//Connexion et chargement de la session
							$key = 'id_profil';
							$val_key = $compteCheck[0]->profil;
							$profilCheck = $this->User_model->profil_utilisateur($key, $val_key);

							$infoUser = $this->Personne_model->one_type_personne_list("id_user", $userCheck[0]->id_user);
							//var_dump($infoUser);exit();
							if ($profilCheck[0]->profil != null) 
							{
								
								//Chargement de la page d'accueil
								$sess_data = $this->session->set_userdata('users',$infoUser);
								redirect('demat/demandeur?redirect='.current_url(),'location');
							}
						}
						elseif($compteCheck[0]->statut_compte == 0)
						{
							//Méssage de retour
							$this->session->set_flashdata("connectError", "Compte désactivé ; Contactez l'administrateur");
							redirect('login/?redirect='.current_url(),'location');
						}
					}
					else
					{
						//Méssage de retour
						$this->session->set_flashdata("connectError", "Vous n'avez pas de compte ; Contactez l'administrateur");
						redirect('login/?redirect='.current_url(),'location');
					}
				}
				else
				{
					//Création de l'utilisateur
					//User
					$userName = $UserId;//"jack.epupu";
					
					$meta4_user = $this->Sageoracle_model->select_mta4_one_people($userName);
					if($meta4_user == null)
					{
						//Personne
						//var_dump($meta4_user);exit();
						$name = $display[0]['sn'][0];//utf8_encode($meta4_user[0]->CSO_N_FIRST_NAME); //
						$surname = $display[0]['givenname'][0];//utf8_encode($meta4_user[0]->CSO_N_FAM_NAME_1); //
						$mailUser = $display[0]['mail'][0];//utf8_encode($meta4_user[0]->STD_EMAIL); //
						$site_de_travail = null;
						$direction = null;
						$unite = null;
						$phone = null;
						$ip_phone = null;
					}
					else
					{
						//Personne
						//var_dump($meta4_user);exit();
						$name = utf8_encode($meta4_user[0]->CSO_N_FIRST_NAME); 
						$surname = utf8_encode($meta4_user[0]->CSO_N_FAM_NAME_1); 
						$mailUser = utf8_encode($meta4_user[0]->STD_EMAIL); 
						$site_de_travail = utf8_encode($meta4_user[0]->STD_N_WORK_LOCAT);
						$direction = utf8_encode($meta4_user[0]->CSO_DIRECTION);
						$unite = utf8_encode($meta4_user[0]->CSO_SOUS_DIRECTION);
						$phone = utf8_encode($meta4_user[0]->CSO_GSM_PHONE);
						$ip_phone = utf8_encode($meta4_user[0]->CSO_IP_PHONE);
					}
					//Profil de compte par defaut (1 = demandeur)
					$profil = 1;
					
					try
					{
						//Création de l'utilisateur
						$infoUser = array('name_user' => $userName,
									'date_create_user' => time() 
								);
						$insertUser = $this->User_model->ajouter_user($infoUser);
						
						if (!empty($insertUser)) 
						{
							//Création du compte de l'utilisateur
							$infoCompte = array('utilisateur' => $insertUser,
								'profil' => $profil,
								'statut_compte' => '1',
								'date_create_compte' => time() 
							);
							$insertCompte = $this->User_model->ajouter_compte($infoCompte);
							
							//Création de l'individu
							$infoPersonne = array('name_personne' => $name,
													'surname_personne' => $surname,
													'mail_personne' => $mailUser,
													'unite' => $unite,
													'direction' => $direction,
													'site_de_travail' => $site_de_travail,
													'id_utilisateur' => $insertUser,
													'phone' => $phone,
													'ip_phone' => $ip_phone,
													'date_create_personne' => time() 
												);

							$insertPersonne = $this->Personne_model->ajouter_personne($infoPersonne);
							
							$infoUser = $this->Personne_model->one_type_personne_list("id_user", $insertUser);
							//var_dump($infoUser);exit();
							if($infoUser != null) 
							{
								//Chargement de la page d'accueil
								$sess_data = $this->session->set_userdata('users',$infoUser);
								redirect('demat/demandeur?redirect='.current_url(),'location');
							}
							else
							{
								//Méssage de retour
								$this->session->set_flashdata("connectError", "Erreur de connexion");
								redirect('login/?redirect='.current_url(),'location');
							}
						}
						else
						{
							//Méssage de retour
							$this->session->set_flashdata("connectError", "Votre compte n'a pas été créée ; veuillez recommencer SVP");
							redirect('login/?redirect='.current_url(),'location');
						}
					}
					catch(Exception $e)
					{
						//Méssage de retour
						$this->session->set_flashdata("connectError", "Une erreur est survenu lors de l'exécution des programme ; ".$e->getMessage());
						redirect('login/?redirect='.current_url(),'location');
					}
				}
			}
			//Ferméture du serveur
			ldap_close($connexion_serveur);
		} 
		else 
		{
			//Méssage de retour
			$this->session->set_flashdata("connectError", "Connexion au serveur échouée");
			redirect('login/?redirect='.current_url(),'location');
			$db->close();
			exit;
		}
		/******************* Fin de recherche dans l'active directory ******************/
		
		
	} 
	
?>