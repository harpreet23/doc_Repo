// public/js/script.js

document.addEventListener("DOMContentLoaded", function () {
  // Client-side validation for the upload form
  const uploadForm = document.getElementById("uploadDocumentForm");
  if (uploadForm) {
    uploadForm.addEventListener("submit", function (event) {
      let isValid = true;

      // Existing fields
      const filenameInput = document.getElementById("filename");
      const documentTypeInput = document.getElementById("document_type");
      const documentFileInput = document.getElementById("document_file");

      // New fields
      const changeRequestTypeInput = document.getElementById(
        "change_request_type"
      );
      const requesterNameInput = document.getElementById("requester_name");
      const requesterEmailInput = document.getElementById("requester_email");
      const subjectInput = document.getElementById("subject");
      const approvedByInput = document.getElementById("approved_by");
      const dateOfRequestInput = document.getElementById("date_of_request");
      const dateOfApprovalInput = document.getElementById("date_of_approval");
      const dateOfImplementationInput = document.getElementById(
        "date_of_implementation"
      );
      // const linkToBrdInput = document.getElementById('link_to_brd'); // Removed
      const remarksInput = document.getElementById("remarks"); // Optional, no required check needed

      // Reset previous validation messages for all fields
      const inputs = [
        filenameInput,
        documentTypeInput,
        documentFileInput,
        changeRequestTypeInput,
        requesterNameInput,
        requesterEmailInput,
        subjectInput,
        approvedByInput,
        dateOfRequestInput,
        dateOfApprovalInput,
        dateOfImplementationInput, // linkToBrdInput removed
      ];
      inputs.forEach((input) => {
        if (input) {
          // Check if element exists
          input.classList.remove("is-invalid", "is-valid");
          const feedbackId = input.id + "Feedback";
          const feedbackElement = document.getElementById(feedbackId);
          if (feedbackElement) {
            feedbackElement.textContent = "";
          }
        }
      });

      // Validate Filename
      if (filenameInput.value.trim() === "") {
        filenameInput.classList.add("is-invalid");
        document.getElementById("filenameFeedback").textContent =
          "Document name is required.";
        isValid = false;
      } else {
        filenameInput.classList.add("is-valid");
      }

      // Validate Primary Document Type
      if (documentTypeInput.value === "") {
        documentTypeInput.classList.add("is-invalid");
        document.getElementById("documentTypeFeedback").textContent =
          "Please select a primary document type.";
        isValid = false;
      } else {
        documentTypeInput.classList.add("is-valid");
      }

      // Validate Change Request Type
      if (changeRequestTypeInput.value === "") {
        changeRequestTypeInput.classList.add("is-invalid");
        document.getElementById("changeRequestTypeFeedback").textContent =
          "Please select a Change Request Type.";
        isValid = false;
      } else {
        changeRequestTypeInput.classList.add("is-valid");
      }

      // Validate Requester Name
      if (requesterNameInput.value.trim() === "") {
        requesterNameInput.classList.add("is-invalid");
        document.getElementById("requesterNameFeedback").textContent =
          "Requester Name is required.";
        isValid = false;
      } else {
        requesterNameInput.classList.add("is-valid");
      }

      // Validate Requester Email
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (requesterEmailInput.value.trim() === "") {
        requesterEmailInput.classList.add("is-invalid");
        document.getElementById("requesterEmailFeedback").textContent =
          "Requester Email is required.";
        isValid = false;
      } else if (!emailRegex.test(requesterEmailInput.value.trim())) {
        requesterEmailInput.classList.add("is-invalid");
        document.getElementById("requesterEmailFeedback").textContent =
          "Please enter a valid email address.";
        isValid = false;
      } else {
        requesterEmailInput.classList.add("is-valid");
      }

      // Validate Subject
      if (subjectInput.value.trim() === "") {
        subjectInput.classList.add("is-invalid");
        document.getElementById("subjectFeedback").textContent =
          "Subject is required.";
        isValid = false;
      } else {
        subjectInput.classList.add("is-valid");
      }

      // Validate Approved By
      if (approvedByInput.value.trim() === "") {
        approvedByInput.classList.add("is-invalid");
        document.getElementById("approvedByFeedback").textContent =
          "Approved By is required.";
        isValid = false;
      } else {
        approvedByInput.classList.add("is-valid");
      }

      // Validate Date of Request
      if (dateOfRequestInput.value.trim() === "") {
        dateOfRequestInput.classList.add("is-invalid");
        document.getElementById("dateOfRequestFeedback").textContent =
          "Date of Request is required.";
        isValid = false;
      } else {
        dateOfRequestInput.classList.add("is-valid");
      }

      // Validate Date of Approval
      if (dateOfApprovalInput.value.trim() === "") {
        dateOfApprovalInput.classList.add("is-invalid");
        document.getElementById("dateOfApprovalFeedback").textContent =
          "Date of Approval is required.";
        isValid = false;
      } else {
        dateOfApprovalInput.classList.add("is-valid");
      }

      // Validate Date of Implementation
      if (dateOfImplementationInput.value.trim() === "") {
        dateOfImplementationInput.classList.add("is-invalid");
        document.getElementById("dateOfImplementationFeedback").textContent =
          "Date of Implementation is required.";
        isValid = false;
      } else {
        dateOfImplementationInput.classList.add("is-valid");
      }

      // Link to BRD validation removed
      /*
            if (linkToBrdInput.value.trim() !== '') {
                try {
                    new URL(linkToBrdInput.value.trim());
                    linkToBrdInput.classList.add('is-valid');
                } catch (e) {
                    linkToBrdInput.classList.add('is-invalid');
                    document.getElementById('linkToBrdFeedback').textContent = 'Please enter a valid URL for BRD Link.';
                    isValid = false;
                }
            } else {
                linkToBrdInput.classList.remove('is-invalid', 'is-valid'); // Clear validation if empty
            }
            */

      // Validate Document File (existing logic)
      if (documentFileInput.files.length === 0) {
        documentFileInput.classList.add("is-invalid");
        document.getElementById("documentFileFeedback").textContent =
          "Please select a file to upload.";
        isValid = false;
      } else {
        const file = documentFileInput.files[0];
        const allowedExtensions = [
          "pdf",
          "doc",
          "docx",
          "txt",
          "jpg",
          "jpeg",
          "png",
        ];
        const maxFileSize = 5 * 1024 * 1024; // 5 MB

        const fileExtension = file.name.split(".").pop().toLowerCase();
        if (!allowedExtensions.includes(fileExtension)) {
          documentFileInput.classList.add("is-invalid");
          document.getElementById("documentFileFeedback").textContent =
            "Invalid file type. Allowed: " + allowedExtensions.join(", ");
          isValid = false;
        } else if (file.size > maxFileSize) {
          documentFileInput.classList.add("is-invalid");
          document.getElementById("documentFileFeedback").textContent =
            "File size exceeds 5MB limit.";
          isValid = false;
        } else {
          documentFileInput.classList.add("is-valid");
        }
      }

      if (!isValid) {
        event.preventDefault(); // Prevent form submission
      }
    });
  }

  // Client-side validation for the login form (existing logic)
  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    loginForm.addEventListener("submit", function (event) {
      let isValid = true;

      const usernameInput = document.getElementById("username");
      const passwordInput = document.getElementById("password");
      const captchaInput = document.getElementById("captcha");

      // Reset previous validation messages
      usernameInput.classList.remove("is-invalid", "is-valid");
      passwordInput.classList.remove("is-invalid", "is-valid");
      captchaInput.classList.remove("is-invalid", "is-valid");
      document.getElementById("usernameFeedback").textContent = "";
      document.getElementById("passwordFeedback").textContent = "";
      document.getElementById("captchaFeedback").textContent = "";

      // Validate Username
      if (usernameInput.value.trim() === "") {
        usernameInput.classList.add("is-invalid");
        document.getElementById("usernameFeedback").textContent =
          "Username is required.";
        isValid = false;
      } else {
        usernameInput.classList.add("is-valid");
      }

      // Validate Password
      if (passwordInput.value.trim() === "") {
        passwordInput.classList.add("is-invalid");
        document.getElementById("passwordFeedback").textContent =
          "Password is required.";
        isValid = false;
      } else {
        passwordInput.classList.add("is-valid");
      }

      // Validate CAPTCHA
      if (captchaInput.value.trim() === "") {
        captchaInput.classList.add("is-invalid");
        document.getElementById("captchaFeedback").textContent =
          "CAPTCHA is required.";
        isValid = false;
      } else {
        captchaInput.classList.add("is-valid");
      }

      if (!isValid) {
        event.preventDefault(); // Prevent form submission
      }
    });
  }
});
