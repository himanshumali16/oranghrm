<?php

/**
 * OrangeHRM is a comprehensive Human Resource Management (HRM) System that captures
 * all the essential functionalities required for any enterprise.
 * Copyright (C) 2006 OrangeHRM Inc., http://www.orangehrm.com
 *
 * OrangeHRM is free software; you can redistribute it and/or modify it under the terms of
 * the GNU General Public License as published by the Free Software Foundation; either
 * version 2 of the License, or (at your option) any later version.
 *
 * OrangeHRM is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY;
 * without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 * See the GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License along with this program;
 * if not, write to the Free Software Foundation, Inc., 51 Franklin Street, Fifth Floor,
 * Boston, MA  02110-1301, USA
 *
 */
class AddJobVacancyForm extends BaseForm
{

    private $vacancyService;
    private $vacancyId;
    private $jobTitleService;
    private $employeeService;

    /**
     * This method will return an instance of Employee Service.
     * @returns EmployeeService
     */
    public function getEmployeeService()
    {
        if (!$this->employeeService instanceof EmployeeService) {
            $this->employeeService = new EmployeeService();
        }
        return $this->employeeService;
    }


    /**
     * This method will create an instance of Employee Service.
     * @param EmployeeService $employeeService
     */
    public function setEmployeeService(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function getJobTitleService()
    {
        if (is_null($this->jobTitleService)) {
            $this->jobTitleService = new JobTitleService();
            $this->jobTitleService->setJobTitleDao(new JobTitleDao());
        }
        return $this->jobTitleService;
    }

    /**
     * Get VacancyService
     * @returns VacncyService
     */
    public function getVacancyService()
    {
        if (is_null($this->vacancyService)) {
            $this->vacancyService = new VacancyService();
            $this->vacancyService->setVacancyDao(new VacancyDao());
        }
        return $this->vacancyService;
    }

    /**
     * Set VacancyService
     * @param VacancyService $vacancyService
     */
    public function setVacancyService(VacancyService $vacancyService)
    {
        $this->vacancyService = $vacancyService;
    }

    /**
     *
     */
    public function configure()
    {

        $jobTitleList = $this->getJobTitleList();

        $this->vacancyId = $this->getOption('vacancyId');
        if (isset($this->vacancyId)) {
            $vacancy = $this->getVacancyDetails($this->vacancyId);
        }


        $vacancyPermissions = $this->getOption('vacancyPermissions');

        //creating widgets
        $widgets = array(
            'jobTitle' => new sfWidgetFormSelect(array('choices' => $jobTitleList)),
            'name' => new sfWidgetFormInputText(),
            'hiringManager' => new sfWidgetFormInputText(),
            'hiringManagerId' => new sfWidgetFormInputHidden(),
            'noOfPositions' => new sfWidgetFormInputText(),
            'description' => new sfWidgetFormTextArea(),
            'status' => new sfWidgetFormInputCheckbox(array(), array('value' => 'on')),
            'publishedInFeed' => new sfWidgetFormInputCheckbox(array(), array('value' => 'on')),
            'RecruiterList' => new sfWidgetFormChoice(array(
                'choices' => json_decode($this->getRecruiterList(), true),
            )),
            'sendEmail' => new sfWidgetFormInputCheckbox(array(), array('value' => 'on')),

        );

        $inputDatePattern = sfContext::getInstance()->getUser()->getDateFormat();

        //Setting validators
        $validators = array(
            'jobTitle' => new sfValidatorString(array('required' => true)),
            'name' => new sfValidatorString(array('required' => true)),
            'hiringManager' => new sfValidatorString(array('required' => true)),
            'hiringManagerId' => new sfValidatorInteger(array('required' => true, 'min' => 0)),
            'noOfPositions' => new sfValidatorInteger(array('required' => false, 'min' => 0)),
            'description' => new sfValidatorString(array('required' => false, 'max_length' => 41000)),
            'status' => new sfValidatorString(array('required' => false)),
            'sendEmail' => new sfValidatorString(array('required' => false)),
            'publishedInFeed' => new sfValidatorString(array('required' => false)),
            'RecruiterList' => new sfValidatorChoice(array(
                'required' => false,
                'choices' => array_keys(json_decode($this->getRecruiterList(), true))
            )),

        );

        // check create and update permissions

        $userId = sfContext::getInstance()->getUser()->getAttribute('auth.userRoleId');

        if ($userId != 6) {
            if (
                (!$vacancyPermissions->canCreate() && empty($this->vacancyId)) ||
                (!$vacancyPermissions->canUpdate() && $this->vacancyId > 0)
            ) {

                foreach ($widgets as $widget) {
                    $widget->setAttribute('disabled', 'disabled');
                }
            }
        }

        $this->setWidgets($widgets);
        $this->setValidators($validators);

        $this->widgetSchema->setNameFormat('addJobVacancy[%s]');
        if (isset($vacancy) && $vacancy != null) {
            $this->setDefault('jobTitle', $vacancy->getJobTitleCode());
            $this->setDefault('name', $vacancy->getName());
            $this->setDefault('hiringManager', $vacancy->getHiringManagerFullName());
            $this->setDefault('noOfPositions', $vacancy->getNoOfPositions());
            $this->setDefault('description', $vacancy->getDescription());
            if ($vacancy->getRecruiterId()) {
                $this->setDefault('RecruiterList', $vacancy->getRecruiterId());
            }

            if ($vacancy->getStatus() == JobVacancy::ACTIVE) {
                $this->setDefault('status', $vacancy->getStatus());
            }
            if ($vacancy->getPublishedInFeed() == JobVacancy::PUBLISHED) {
                $this->setDefault('publishedInFeed', $vacancy->getStatus());
            }
            $this->setDefault('userId', $userId);
        } else {
            $this->setDefault('status', JobVacancy::ACTIVE);
            $this->setDefault('publishedInFeed', JobVacancy::PUBLISHED);
        }
    }

    /**
     *
     */
    public function save()
    {

        if (empty($this->vacancyId)) {
            $jobVacancy = new JobVacancy();
            $jobVacancy->definedTime = date('Y-m-d H:i:s');
            $jobVacancy->updatedTime = date('Y-m-d H:i:s');
        } else {
            $jobVacancy = $this->getVacancyService()->getVacancyById($this->vacancyId);
            $jobVacancy->updatedTime = date('Y-m-d H:i:s');
        }
        $jobVacancy->jobTitleCode = $this->getValue('jobTitle');
        $jobVacancy->name = $this->getValue('name');
        $jobVacancy->setEmployee($this->getEmployeeService()->getEmployee($this->getValue('hiringManagerId')));
        $jobVacancy->noOfPositions = $this->getValue('noOfPositions');
        $jobVacancy->description = $this->getValue('description');
        $jobVacancy->recruiter_id = $this->getValue('RecruiterList');
        $jobVacancy->status = JobVacancy::CLOSED;


      

            $recruitermail = [
                'recruiter_id' => $jobVacancy->recruiter_id,
                'emp_work_email' => $_SESSION[$jobVacancy->recruiter_id]['emp_work_email'] ?? null,
            ];
       
        $status = $this->getValue('status');
        if (!empty($status)) {
            $jobVacancy->status = JobVacancy::ACTIVE;
        }

        $publishInFeed = $this->getValue('publishedInFeed');
        $jobVacancy->publishedInFeed = JobVacancy::NOT_PUBLISHED;
        if (!empty($publishInFeed)) {
            $jobVacancy->publishedInFeed = JobVacancy::PUBLISHED;
        }

        $this->getVacancyService()->saveJobVacancy($jobVacancy);
        $shouldSend = $this->getValue('sendEmail');
        // echo "<pre>";
        // print_r($jobVacancy);die;
        if (!empty($shouldSend)) {
            $this->sendEmailToHiringManager($jobVacancy,$recruitermail);
        }
        return $jobVacancy->getId();
    }

    /**
     * Returns Vacancy List
     * @return array
     */
    public function getVacancyList()
    {
        $list = array();
        $vacancyList = $this->getVacancyService()->getVacancyList();
        foreach ($vacancyList as $vacancy) {
            $list[] = array('id' => $vacancy->getId(), 'name' => $vacancy->getName());
        }
        return json_encode($list);
    }

    /**
     * Returns job Title List
     * @return array
     */
    private function getJobTitleList()
    {
        $jobTitleList = $this->getJobTitleService()->getJobTitleList();
        $list = array("" => "-- " . __('Select') . " --");
        foreach ($jobTitleList as $jobTitle) {
            $list[$jobTitle->getId()] = $jobTitle->getJobTitleName();
        }
        return $list;
    }

    /**
     *
     * @return <type>
     */
    public function getHiringManagerListAsJson()
    {

        $jsonArray = array();
        $employeeService = new EmployeeService();
        $employeeService->setEmployeeDao(new EmployeeDao());

        $properties = array("empNumber", "firstName", "middleName", "lastName", "termination_id");
        $employeeList = $employeeService->getEmployeePropertyList($properties, 'lastName', 'ASC', true);
  
        foreach ($employeeList as $employee) {
            $empNumber = $employee['empNumber'];
            $name = trim(trim($employee['firstName'] . ' ' . $employee['middleName'], ' ') . ' ' . $employee['lastName']);

            $jsonArray[] = array('name' => $name, 'id' => $empNumber);
        }
        $jsonString = json_encode($jsonArray);
 
        return $jsonString;
    }

    public function getRecruiterList()
    {
        $conn = Doctrine_Manager::connection();

        $rows = $conn->fetchAll("
            SELECT u.emp_number, CONCAT(e.emp_firstname, ' ', e.emp_lastname) AS full_name,e.emp_work_email
            FROM ohrm_user u
            LEFT JOIN hs_hr_employee e ON u.emp_number = e.emp_number
            WHERE u.user_role_id = 5
            ORDER BY full_name ASC
        ");

        $jsonArray = array();
        $jsonArray[] = 'Selected';
        foreach ($rows as $r) {
            $jsonArray[$r['emp_number']] = $r['full_name'];
            $_SESSION[$r['emp_number']]['emp_work_email'] = $r['emp_work_email'];

        }
     
        return json_encode($jsonArray);
    }


    /**
     *
     * @param <type> $vacancyId
     * @return <type>
     */
    private function getVacancyDetails($vacancyId)
    {

        return $this->getVacancyService()->getVacancyById($vacancyId);
    }


    protected function sendEmailToHiringManager(JobVacancy $jobVacancy, $recruitermail)
    {
        // Get hiring manager (employee record)
        $hiringManager = $jobVacancy->getEmployee();
        if (!$hiringManager) {
            return false;
        }

        $to = $hiringManager->getEmpWorkEmail();
        if (empty($to)) {
            return false; // no email configured
        }
        // $to = 'himanshu.mali@woodenstreet.com';

        // Subject and HTML body
        $subject = sprintf("New Job Vacancy Assigned: %s", $jobVacancy->getName());
        $body = sprintf(
            '
            <div style="font-family: Arial, sans-serif; color: #333; font-size: 14px; line-height: 1.6;">
                <p>Dear <strong>%s</strong>,</p>
        
                <p>
                    We are pleased to inform you that a new job vacancy has been assigned to you for review and further action.
                </p>
        
                <div style="background: #f7f7f7; padding: 15px; border-left: 4px solid #4CAF50; margin: 20px 0;">
                    <h3 style="margin: 0 0 10px 0; font-size: 16px; color: #4CAF50;">Vacancy Details</h3>
                    <p style="margin: 5px 0;"><strong>Vacancy Title:</strong> %s</p>
                    <p style="margin: 5px 0;"><strong>Position:</strong> %s</p>
                    <p style="margin: 5px 0;"><strong>No. of Positions:</strong> %s</p>
                </div>
        
                <p>
                    Kindly proceed with the required recruitment steps as per the company process.
                </p>
        
                <p style="margin-top: 30px;">
                    Regards,<br>
                    <strong>HR Team</strong><br>
                    WoodenStreet
                </p>
            </div>
            ',
            $hiringManager->getFullName(),
            $jobVacancy->getName(),
            $jobVacancy->getJobTitle() ? $jobVacancy->getJobTitle()->getJobTitleName() : '',
            $jobVacancy->getNoOfPositions()
        );

        try {

            $transport = new Swift_SmtpTransport('smtp.gmail.com', 465, 'ssl');
            $transport->setUsername('mail-bot@woodenstreet.com');
            $transport->setPassword('mzwd kqxb tvvu zedk');


            $swiftMailer = new Swift_Mailer($transport);
          

            $message = new Swift_Message($subject);
            $message->setFrom(['care@woodenstreet.com' => 'HR Team']);
            $message->setTo([$to]);
            if (!empty($recruitermail['emp_work_email'])) {
                $message->setCc([$recruitermail['emp_work_email']]);
            }
            $message->setBody($body, 'text/html');
            $message->setCharset('UTF-8');


            $result = $swiftMailer->send($message);


            if ($result > 0) {
                error_log("Email SENT successfully to $to");
            } else {
                error_log("Email FAILED to send to $to");
            }

        } catch (Exception $e) {
            error_log("Email sending error: " . $e->getMessage());
            return false;
        }
        return true;
    }

}

