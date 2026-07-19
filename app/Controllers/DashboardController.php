<?php

final class DashboardController
{
    public function __construct(
        private PatientService $patients,
        private AppointmentService $appointments
    ) {
    }

    public function index(): void
    {
        require_login();

        render('dashboard/index', [
            'title' => 'Bảng điều khiển',
            'patientStats' => $this->patients->dashboardStats(),
            'appointmentStats' => $this->appointments->dashboardStats(),
        ]);
    }
}
