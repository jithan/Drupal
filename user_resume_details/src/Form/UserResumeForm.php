<?php

namespace Drupal\user_resume_details\Form;

use Drupal\Core\Form\FormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Database\Database;
use Drupal\file\Entity\File;
use Drupal\Core\Messenger\MessengerInterface;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Provides a form for users to submit their details and resume.
 */
class UserResumeForm extends FormBase {

  /**
   * The messenger service.
   *
   * @var \Drupal\Core\Messenger\MessengerInterface
   */
  protected $messenger;

  /**
   * Constructs a new UserResumeForm object.
   *
   * @param \Drupal\Core\Messenger\MessengerInterface $messenger
   *   The messenger service.
   */
  public function __construct(MessengerInterface $messenger) {
    $this->messenger = $messenger;
  }

  /**
   * {@inheritdoc}
   */
  public static function create(ContainerInterface $container) {
    return new static(
      $container->get('messenger')
    );
  }

  /**
   * {@inheritdoc}
   */
  public function getFormId() {
    return 'user_resume_details_form';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state) {
    // Textfield for Full Name.
    $form['full_name'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Full Name'),
      '#required' => TRUE,
      '#description' => $this->t('Please enter your full name.'),
    ];

    // Email field for Email.
    $form['email'] = [
      '#type' => 'email',
      '#title' => $this->t('Email'),
      '#required' => TRUE,
      '#description' => $this->t('Please enter a valid email address.'),
    ];

    // Textfield for Phone Number.
    $form['phone_number'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Phone Number'),
      '#required' => TRUE,
      '#description' => $this->t('Please enter your phone number.'),
    ];

    // Number field for Experience.
    $form['experience'] = [
      '#type' => 'number',
      '#title' => $this->t('Experience (in years)'),
      '#required' => TRUE,
      '#min' => 0,
      '#description' => $this->t('Please enter your years of experience.'),
    ];

    // Textarea for Skills.
    $form['skills'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Skills'),
      '#required' => TRUE,
      '#description' => $this->t('Please list your relevant skills.'),
    ];

    // Managed file upload for Resume.
    $form['resume_upload'] = [
      '#type' => 'managed_file',
      '#title' => $this->t('Upload Resume'),
      '#required' => TRUE,
      '#description' => $this->t('Allowed file types: pdf, doc, docx.'),
      '#upload_location' => 'public://resumes/',
      '#upload_validators' => [
        'file_validate_extensions' => ['pdf doc docx'],
      ],
    ];

    // Submit button.
    $form['actions']['#type'] = 'actions';
    $form['actions']['submit'] = [
      '#type' => 'submit',
      '#value' => $this->t('Submit'),
      '#button_type' => 'primary',
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function validateForm(array &$form, FormStateInterface $form_state) {
    parent::validateForm($form, $form_state);

    // Validate email format.
    $email = $form_state->getValue('email');
    if (!\Drupal::service('email.validator')->isValid($email)) {
      $form_state->setErrorByName('email', $this->t('The email address %email is not valid.', ['%email' => $email]));
    }
  }

  /**
   * {@inheritdoc}
   */
  public function submitForm(array &$form, FormStateInterface $form_state) {
    // Get form values.
    $full_name = $form_state->getValue('full_name');
    $email = $form_state->getValue('email');
    $phone_number = $form_state->getValue('phone_number');
    $experience = $form_state->getValue('experience');
    $skills = $form_state->getValue('skills');
    $resume_fid = $form_state->getValue(['resume_upload', 0]);

    // Make the resume file permanent.
    if (!empty($resume_fid)) {
      $file = File::load($resume_fid);
      if ($file) {
        $file->setPermanent();
        $file->save();
      }
    }

    // Save data to the custom database table.
    $connection = Database::getConnection();
    $connection->insert('user_resume_data')
      ->fields([
        'full_name' => $full_name,
        'email' => $email,
        'phone_number' => $phone_number,
        'experience' => $experience,
        'skills' => $skills,
        'resume_fid' => $resume_fid,
        'created' => time(),
      ])
      ->execute();

    // Show a success message.
    $this->messenger->addStatus($this->t('Your application has been submitted successfully.'));

    // Redirect to the thank you page.
    $form_state->setRedirect('user_resume_details.thank_you');
  }

}
