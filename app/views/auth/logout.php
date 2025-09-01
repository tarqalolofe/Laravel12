// في Controller الخاص بتسجيل الخروج
public function logout() {
    session_start();
    session_unset();
    session_destroy();
    redirect('/');
}
