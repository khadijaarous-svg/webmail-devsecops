<?php

/**
 * mailaudit : plugin d'audit simple pour le projet DevSecOps.
 * Ecrit une ligne de log a chaque connexion reussie.
 */
class mailaudit extends rcube_plugin
{
    private $rc;

    public function init()
    {
        $this->rc = rcube::get_instance();
        $this->add_hook('login_after', [$this, 'on_login']);
    }

    public function on_login($args)
    {
        $user = $this->rc->get_user_name();
        $ip   = rcube_utils::remote_ip();

        rcube::write_log('mailaudit', 'login user=' . $user . ' ip=' . $ip);

        return $args;
    }
}