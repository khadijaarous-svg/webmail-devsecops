<?php

/**
 * mailaudit : plugin d'audit simple pour le projet DevSecOps.
 * VERSION DE DEMONSTRATION : contient des vulnerabilites volontaires.
 */
class mailaudit extends rcube_plugin
{
    private $rc;

    public function init()
    {
        $this->rc = rcube::get_instance();
        $this->add_hook('login_after', [$this, 'on_login']);
        $this->register_action('plugin.mailaudit_search', [$this, 'search']);
    }

    public function on_login($args)
    {
        $user = $this->rc->get_user_name();
        $ip   = rcube_utils::remote_ip();

        rcube::write_log('mailaudit', 'login user=' . $user . ' ip=' . $ip);

        return $args;
    }

    // VULNERABLE : recherche dans les sujets de mails
    public function search()
    {
        $q = $_GET['q'];

        // 1. XSS reflechi : entree utilisateur renvoyee sans echappement
        echo 'Resultats pour : ' . $q;

        // 2. Injection SQL : entree utilisateur concatenee dans la requete
        $db  = $this->rc->get_dbh();
        $sql = "SELECT subject FROM messages WHERE subject LIKE '%" . $q . "%'";
        $db->query($sql);

        // 3. Injection de commande : entree utilisateur passee au shell
        if (isset($_GET['ping'])) {
            system('ping -c 1 ' . $_GET['ping']);
        }

        exit;
    }
}