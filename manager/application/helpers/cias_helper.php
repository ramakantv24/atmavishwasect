<?php if(!defined('BASEPATH')) exit('No direct script access allowed');


/**
 * This function is used to print the content of any data
 */
function pre($data)
{
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}

/**
 * This function used to get the CI instance
 */
if(!function_exists('get_instance'))
{
    function get_instance()
    {
        $CI = &get_instance();
    }
}

/**
 * This function used to generate the hashed password
 * @param {string} $plainPassword : This is plain text password
 */
if(!function_exists('getHashedPassword'))
{
    function getHashedPassword($plainPassword)
    {
        return password_hash($plainPassword, PASSWORD_DEFAULT);
    }
}

/**
 * This function used to generate the hashed password
 * @param {string} $plainPassword : This is plain text password
 * @param {string} $hashedPassword : This is hashed password
 */
if(!function_exists('verifyHashedPassword'))
{
    function verifyHashedPassword($plainPassword, $hashedPassword)
    {
        return password_verify($plainPassword, $hashedPassword) ? true : false;
    }
}

/**
 * This method used to get current browser agent
 */
if(!function_exists('getBrowserAgent'))
{
    function getBrowserAgent()
    {
        $CI = get_instance();
        $CI->load->library('user_agent');

        $agent = '';

        if ($CI->agent->is_browser())
        {
            $agent = $CI->agent->browser().' '.$CI->agent->version();
        }
        else if ($CI->agent->is_robot())
        {
            $agent = $CI->agent->robot();
        }
        else if ($CI->agent->is_mobile())
        {
            $agent = $CI->agent->mobile();
        }
        else
        {
            $agent = 'Unidentified User Agent';
        }

        return $agent;
    }
}

if(!function_exists('setProtocol'))
{
    function setProtocol()
    {
        $CI = &get_instance();
                    
        $CI->load->library('email');
        
        $config['protocol'] = PROTOCOL;
        $config['mailpath'] = MAIL_PATH;
        $config['smtp_host'] = SMTP_HOST;
        $config['smtp_port'] = SMTP_PORT;
        $config['smtp_user'] = SMTP_USER;
        $config['smtp_pass'] = SMTP_PASS;
        $config['charset'] = "utf-8";
        $config['mailtype'] = "html";
        $config['newline'] = "\r\n";
        
        $CI->email->initialize($config);
        
        return $CI;
    }
}

if(!function_exists('emailConfig'))
{
    function emailConfig()
    {
        $CI->load->library('email');
        $config['protocol'] = PROTOCOL;
        $config['smtp_host'] = SMTP_HOST;
        $config['smtp_port'] = SMTP_PORT;
        $config['mailpath'] = MAIL_PATH;
        $config['charset'] = 'UTF-8';
        $config['mailtype'] = "html";
        $config['newline'] = "\r\n";
        $config['wordwrap'] = TRUE;
    }
}

if(!function_exists('resetPasswordEmail'))
{
    function resetPasswordEmail($detail)
    {
        $data["data"] = $detail;
        // pre($detail);
        // die;
        
        $CI = setProtocol();        
        
        $CI->email->from(EMAIL_FROM, FROM_NAME);
        $CI->email->subject("Reset Password");
        $CI->email->message($CI->load->view('email/resetPassword', $data, TRUE));
        $CI->email->to($detail["email"]);
        $status = $CI->email->send();
        
        return $status;
    }
}

if(!function_exists('setFlashData'))
{
    function setFlashData($status, $flashMsg)
    {
        $CI = get_instance();
        $CI->session->set_flashdata($status, $flashMsg);
    }
}

if(!function_exists('activate_menu')) {
    function activate_menu($url, $start = 0) {
        $path = join('/',array_slice(get_instance()->uri->segment_array(), $start));
        $ret_val = "";
        if (strpos($path, $url) !== false || $path === '/') {
                $ret_val = 'active';
        }
        return $ret_val;
    }
}


if(!function_exists('slugify'))
{
	function slugify($str, $delimiter = '-'){
        $slug = strtolower(trim(preg_replace('/[\s-]+/', $delimiter, preg_replace('/[^A-Za-z0-9-]+/', $delimiter, preg_replace('/[&]/', 'and', preg_replace('/[\']/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $str))))), $delimiter));
        return $slug;
    } 
}


if(!function_exists('getTalukaList')) {
    function getTalukaList() {
        $str ="Afzalpura,Ajjampura,Alanda,Almel,Alnavara,Aluru,Ankola,Annigeri,Arakalagudu,Arasikere,Athani,Aurad,Babaleshwar,Badami,Bagalkote,Bagepalli,Bailhongal,Ballari,Bangarapete,Bantwala,Basavakalyana,BasavanaBagewadi,Belagavi,Beltangadi,Beluru,Bengaluru,Bhadravathi,Bhalki,Bhatkal,Bidar,Bilagi,Brahmavara,Byadgi,Byndoor,Chadchan,Challakere,Chamarajanagara,Channapatna,Channarayapattana,Chelur,Chikkaballapura,Chikkamagaluru,Chikkanayakanahalli,Chikkodi,Chincholi,Chintamani,Chitapura,Chitgoppa,Chitradurga,Dandeli,Davanagere,Devadurga,Devanahalli,DevaraHipparagi,Dharawada,Doddaballapura,Gadaga,Gangavathi Gold Fields ,Gauribidanur,Gokak,Gubbi,Gudibanda,Guledgudda,Gundlupete,Gurmitkal,Hagaribommanahalli,Haliyal,Hangal,Hanur,Harihara,Harohalli,Harpanahalli,Hassan,Haveri,Hebri,Heggadadevanakote,Hirekeruru,Hiriyur,Holalkere,Holenarsipura,Honnali,Honnavar,HoovinaHadagali,Hosadurga,Hosakote,Hosanagara,Hosapete,Hubballi,Hubballi(Rural),Hukkeri,Hulsoor,Humnabad,Hunagunda,hunasagi,Hunasuru,Hunsagi,Ilkal,Indi,Jagalur,Jamkhandi,Jevargi,Joida,Kadaba,Kadur,Kagawada,Kalaburagi,kalagi,Kalasa,Kalghatgi,Kamalnagar,kamlapur,Kanakagiri,Kanakapura,Karatagi,Karawara,Karkala,Kaup,Kengeri,Khanapura,Kitturu,Kolar,Kolara,Kolhar,Kollegala,Koppa,Koppala,Koratagere,Krishnaraja,Krishnarajanagara,Krishnarajpet,Kudligi,Kukanoor,Kumta,Kundapura,Kundgol (Urban),Kunigal,Kushtagi,Lingsugur,Maddur,Madhugiri,Madikeri,Magadi,Malavalli,Maluru,Mandya,Mangaluru,Manvi,Maski,Molakalmuru,Moodbidri,Mudalgi,Muddebihal,Mudhol |gf,Mudigere,Mulabagilu,Mulki,Mundargi,Mundgod,Mysuru,Nagamangala,Nanjanagudu,Narasimharajapura,Nargund,Navalgund,Nelamangala,Nidagundi,Nippani,Nyamathi,Pandavapura,Pavagada,Piriyapattana,Puttur,RabkaviBanhatti,Raichur,Ramadurga,Ramanagara,Rampura,Ranibennur,Rattihalli,Raybag,Ron,Sagara,Sakleshpura,Saligrama,Sanduru,Saragur,Savadatti,Savanuru,Sedam,Shahabad,Shahapura,Shiggavi,Shikaripura,Shirahatti,Shivamogga,Siddapura,Sidlaghatta,Sindgi,Sindhnur,Sira,Siraguppa,Sirawara,Sirsi,Somawarapete,Soraba,Sringeri,Srinivasapura,Srirangapattana,Sulya,Surapura,T.Narasipura,Talikote,Tarikere,Terdala,Tikota,Tiptur,Tirthahalli,Tumakuru,Turuvekere,Udupi,Ullal,Vadagera,Vijayapura,Virajapete,Yadagiri,yadrami,Yalaburga,Yargatti,Yelahankapura,Yelanduru,Yellapur";
        $str_arr = explode (",", $str);  
        return $str_arr;
    }
}

if(!function_exists('getSubCategoryList')) {
    function getSubCategoryList() {
        $str ="1000-BIRTH,1500-BORN BABY DEATH,2000-DISABLE BABY BORN/TWINS,3000-DEATH/TWINS BABY DEATH,4000-DISABILITY/1-BIRTH & 1-DEATH,5000-2-BABY BIRTH & 1-DEATH,6000-2-DEATH/1-DEATH & 3-BIRTH,7000-2-DEATH & 1-BIRTH,8000-2-DEATH & 2-BIRTH,9000-3-DEATH/2-DEATH & 3-BIRTH,10000-3-DEATH & 1-BIRTH,11000-3-DEATH & 2-BIRTH,12000-4-DEATH/3-DEATH & 3-BIRTH,OTHER HELP";
        $str_arr = explode (",", $str);  
        return $str_arr;
    }
}

if(!function_exists('getDistrictList')) {
    function getDistrictList() {
        $str ="BAGALKOTE,BENGALURU URBAN,BENGALURU RURAL,BELAGAVI,BALLARI,BIDAR,VIJAYPURA,CHAMARAJNAGAR,CHIKKABALLAPURA,CHIKKAMAGALURU,CHITRADURGA,DAKSHINA KANNADA,DAVANAGERE,
DHARWAD,GADAG,KALABURAGI,HASSAN,HAVERI,KODAGU,KOLAR,KOPPAL,MANDYA,MYSURU,RAICHUR,RAMANAGARA,SHIVAMOGGA,TUMAKURU,UDAPI,UTTARA KANNADA,VIJAYANAGARA,YADGIRI";
        $str_arr = explode (",", $str);  
        return $str_arr;
    }
}

function containsWord($str, $word)
{
    return !!preg_match('#\\b' . preg_quote($word, '#') . '\\b#i', $str);
}

if(!function_exists('getGalleryCategoryList')) {
    function getGalleryCategoryList() {
        $str ="Environment Awareness Programs,Blood Donate Camps,Cultural Programs,Health Awareness Programs,Cleaness Awareness Programs";
        $str_arr = explode (",", $str);  
        return $str_arr;
    }
}

if (!function_exists('getGalleryImagesByCategory')) {
    function getGalleryImagesByCategory($category)
    {
        $CI = &get_instance();
        $CI->load->model('Gallery_model');
        return $CI->Gallery_model->getImagesByCategory($category);
    }
}


?>