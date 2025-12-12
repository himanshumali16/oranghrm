<?php

class JobVacancyHeaderFactory extends ohrmListConfigurationFactory
{

	protected function init()
	{

		$header1 = new ListHeader();
		$header2 = new ListHeader();
		$header3 = new ListHeader();
		$header4 = new ListHeader();
		$header5 = new ListHeader();
		$header6 = new ListHeader();

		$userId = sfContext::getInstance()->getUser()->getAttribute('auth.userRoleId');

		$elementType = 'label';
		$elementProperty = array(
			'getter' => 'getVacancyName',  
		);

		if ($userId == 1 || $userId == 5) {
			$elementType = 'link';
			$elementProperty = array(
				'labelGetter' => 'getVacancyName',
				'placeholderGetters' => array('id' => 'getId'),
				'urlPattern' => 'addJobVacancy?Id={id}',
			);
		}

		$header1->populateFromArray(array(
			'name' => 'Vacancy',
			'width' => '32%',
			'isSortable' => true,
			'sortField' => 'v.name',
			'elementType' => $elementType,
			'elementProperty' => $elementProperty
		));

		$header2->populateFromArray(array(
			'name' => 'Job Title',
			'width' => '30%',
			'isSortable' => true,
			'sortField' => 'jt.job_title',
			'elementType' => 'label',
			'elementProperty' => array('getter' => 'getJobTitleName'),
		));

		$header3->populateFromArray(array(
			'name' => 'Hiring Manager',
			'width' => '12%',
			'isSortable' => true,
			'sortField' => 'e.emp_firstname',
			'elementType' => 'label',
			'elementProperty' => array('getter' => 'getHiringManagerFullName'),
		));



		$header4->populateFromArray(array(
			'name' => 'Status',
			'width' => '5%',
			'isSortable' => true,
			'sortField' => 'v.status',
			'elementType' => 'label',
			'elementProperty' => array('getter' => 'getStateLabel'),
		));


		$header5->populateFromArray(array(
			'name' => 'Hiring Date',
			'width' => '10%',
			'isSortable' => true,
			'sortField' => 'v.defined_time',
			'elementType' => 'label',
			'elementProperty' => array(
				'getter' => 'getDefinedTimeFormatted'
			),
		));

		$header6->populateFromArray(array(
			'name' => 'Assign Recuirter',
			'width' => '12%',
			'isSortable' => true,
			'sortField' => 'e.emp_firstname',
			'elementType' => 'label',
			'elementProperty' => array('getter' => 'getRecruiterFullName'),
		));





		$this->headers = array($header1, $header2, $header3, $header4, $header5,$header6);
	}

	public function getClassName()
	{
		return 'JobVacancy';
	}

}

?>