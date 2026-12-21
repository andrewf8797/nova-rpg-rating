<?php if (! defined('BASEPATH')) {
    exit('No direct script access allowed');
}

require_once MODPATH.'core/libraries/Nova_controller_admin.php';

/**
 * RPG Rating - admin settings page.
 * Reached at extensions/rpg_rating/Manage/index
 */
class __extensions__rpg_rating__Manage extends Nova_controller_admin
{
    public function __construct()
    {
        parent::__construct();

        $this->ci =& get_instance();
        $this->_regions['nav_sub'] = Menu::build('adminsub', 'manageext');
    }

    public function index()
    {
        Auth::check_access('site/settings');

        if (isset($_POST['action']) and $_POST['action'] === 'save') {
            Rpg_rating_ext::save([
                'enabled' => $this->input->post('enabled'),
                'language' => $this->input->post('language'),
                'sex' => $this->input->post('sex'),
                'violence' => $this->input->post('violence'),
                'position' => $this->input->post('position'),
                'align' => $this->input->post('align'),
            ]);

            $flash = [
                'status' => 'success',
                'message' => text_output('RPG Rating settings saved.'),
            ];

            $this->_regions['flash_message'] = Location::view('flash', $this->skin, 'admin', $flash);
        }

        $data = [];
        $data['title'] = 'RPG Rating';
        $data['settings'] = Rpg_rating_ext::settings();

        $this->_regions['title'] .= 'RPG Rating';
        $this->_regions['content'] = $this->extension['rpg_rating']
            ->view('config', $this->skin, 'admin', $data);

        Template::assign($this->_regions);
        Template::render();
    }
}
