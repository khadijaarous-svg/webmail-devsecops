<?php

/**
 * mailaudit : plugin d'audit simple pour le projet DevSecOps.
 * Version corrigee : entrees validees, sortie echappee, requete preparee.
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

    public function search()
    {
        $q = rcube_utils::get_input_value('q', rcube_utils::INPUT_GET);

        // 1. XSS corrige : sortie echappee
        echo 'Resultats pour : ' . rcube::Q($q);

        // 2. Injection SQL corrigee : requete preparee (parametre lie)
        $db = $this->rc->get_dbh();
        $db->query('SELECT user_id FROM ' . $db->table_name('users') . ' WHERE username LIKE ?', '%' . $q . '%');

        // 3. Injection de commande corrigee : appel au shell supprime

        exit;
    }
}