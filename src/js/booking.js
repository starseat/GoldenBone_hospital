$(function() {
  if (isMobileDevice()) {
    $(".calendar-icon").hide(); // 모바일 화면에선 달력 아이콘 삭제
  }

  bindingEvent_requiredCheckInpus();
  bindingEvent_dateSelectCss();
});

function isMobileDevice() {
  const ua = navigator.userAgent || navigator.vendor || window.opera;
  const touch = window.matchMedia("(pointer: coarse)").matches;

  return (
    /android|webos|iphone|ipad|ipod|blackberry|iemobile|opera mini/i.test(ua) ||
    touch
  );
}

function onSubmitBooking() {
    if(!_checkForm()) {
      return false;
    }
    const reqParam = _getParams();
    _sendBooking(reqParam);
}

function _sendBooking(reqParam) {
    // console.log("_sendBooking >> ", JSON.stringify(reqParam));

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "./mail/sendMail.php", true);
    xhr.setRequestHeader("Content-Type", "application/json");

    xhr.onreadystatechange = function() {
    if (xhr.readyState === XMLHttpRequest.DONE) {
        if (xhr.status === 200) {
            console.log('api request success:', xhr.responseText);
            const responseData = xhr.responseText;
            const responseObj = JSON.parse(responseData);
            if(responseObj.result) {
                alert("예약 상담이 신청되었습니다.");
                clearBookingForm();
            } else {
                alert("예약 상담이 신청이 안되었어요.\n" + responseObj.message);
            }
        } else {
            console.error('전송 실패. status:', xhr.status);
            console.error(xhr)
            alert('예약 상담이 신청이 실패하였습니다. 잠시 후 다시 시도해주세요.');
        }
    }};

    xhr.send(JSON.stringify(reqParam));
}

function _checkForm() {
  // 체크 - 이름
  const name = document.getElementById("name").value;
  if (!name) {
    alert("성명을 입력해 주세요.");
    return false;
  }
  // if (!/^[가-힣a-zA-Z \s]{1,10}$/.test(name)) {
  //   alert("성명 형식이 잘못되었습니다.");
  //   return false;
  // }

  // 체크 - 연락처
  const tell = document.getElementById("tell").value;
  if (!tell) {
    alert("연락처를 입력해 주세요.");
    return false;
  }
  // if (
  //   !/^(01[016789]{1}|02|0[3-6][1-5]{1}|070|080)-?\d{3,4}-?\d{4}$/.test(tell)
  // ) {
  //   alert("연락처 형식이 잘못되었습니다.");
  //   return false;
  // }

  // 체크 - 이메일
  const email = document.getElementById("email").value;
  if (!email) {
    alert("이메일을 입력해 주세요.");
    return false;
  }
  // if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
  //   alert("이메일 형식이 잘못되었습니다.");
  //   return false;
  // }

  // // 체크 - 회사/소속
  // const company = document.getElementById("company").value;
  // if (!company) {
  //   alert("회사/소속을 입력해 주세요.");
  //   return false;
  // }

  // // 체크 - 대관일자
  // const rentalDate = document.getElementById("dateSelect").value;
  // if (!rentalDate) {
  //   alert("대관일자를 입력해 주세요.");
  //   return false;
  // }

  // // 체크 - 대관장소
  // const rentalPlace = document.querySelector('input[name="rentalPlace"]:checked');
  // if (!rentalPlace) {
  //   alert("대관장소를 선택해 주세요.");
  //   return false;
  // }

  // // 체크 - 인원
  // const memberNumber = document.getElementById("memberNumber").value;
  // if (!memberNumber) {
  //   alert("인원을 입력해 주세요.");
  //   return false;
  // }

  // // 체크 - 행사구분
  // const rentalType = document.querySelector('input[name="rentalType"]:checked');
  // if (!rentalType) {
  //   alert("행사구분을 선택해 주세요.");
  //   return false;
  // }

  // // 체크 - 대관시간 - 시작
  // const startTime = document.getElementById("startTime").value;
  // if (!startTime) {
  //   alert("대관 시작시간을 선택해 주세요.");
  //   return false;
  // }
  // // 체크 - 대관시간 - 종료
  // const closeTime = document.getElementById("closeTime").value;
  // if (!closeTime) {
  //   alert("대관 종료시간을 선택해 주세요.");
  //   return false;
  // }

  // // 체크 - 문의사항
  // const message = document.getElementById("message").value;
  // if (!message) {
  //   alert("문의사항을 입력해 주세요.");
  //   return false;
  // }

  return true;
}

function _getParams() {
  return {
    name: document.getElementById("name").value,
    mobile: document.getElementById("tell").value,
    email: document.getElementById("email").value,
    company: document.getElementById("company").value,
    rental_date: document.getElementById("dateSelect").value,
    // rental_place: document.querySelectorAll('input[name="rentalPlace"]:checked').value,
    rental_place: getCheckboxValues("rentalPlace"),
    count: document.getElementById("memberNumber").value,
    // rental_type: document.querySelectorAll('input[name="rentalType"]:checked').value,
    rental_type: getCheckboxValues("rentalType"),
    rental_type_other: "",
    rental_start_time: document.getElementById("startTime").value,
    rental_end_time: document.getElementById("closeTime").value,
    message: document.getElementById("message").value,
    agree1: document.querySelector("#agree01").checked ? "1" : "0",
    agree2: document.querySelector("#agree02").checked ? "1" : "0",
  };
}

function clearBookingForm() {
  // document.getElementById("name").value = "";
  // document.getElementById("tell").value = "";
  // document.getElementById("email").value = "";
  // document.getElementById("company").value = "";

  // document.getElementById("dateSelect").value = ""; // rental_date
  // const rentalPlaces = document.getElementsByName("rentalPlace");
  // for (let i = 0; i < rentalPlaces.length; i++) {
  //   rentalPlaces[i].checked = false;
  // }
  // document.getElementById("memberNumber").value = '';
  // const rentalTypes = document.getElementsByName("rentalType");
  // for (let i = 0; i < rentalTypes.length; i++) {
  //   rentalTypes[i].checked = false;
  // }
  // document.getElementById("startTime").value = '';
  // document.getElementById("closeTime").value = '';
  // document.getElementById("message").value = '';
  window.location.href = window.location.href;
}

function validateInputs() {
  const name = document.getElementById("name").value;
  const tell = document.getElementById("tell").value;
  const email = document.getElementById("email").value;
  // const company = document.getElementById("company").value;

  // const rentalDate = document.getElementById("dateSelect").value;
  // // const rentalPlace = document.querySelector('input[name="rentalPlace"]:checked');
  // // const rentalType = document.querySelector('input[name="rentalType"]:checked');
  // const startTime = document.getElementById("startTime").value;
  // const closeTime = document.getElementById("closeTime").value;
  // const message = document.getElementById("message").value;

  const agree01 = document.querySelector("#agree01").checked;
  const agree02 = document.querySelector("#agree02").checked;

  // const rentalPlace = Array.from(document.querySelectorAll('input[name="rentalPlace"]')).some(checkbox => checkbox.checked);
  // const rentalType = Array.from(document.querySelectorAll('input[name="rentalType"]')).some(checkbox => checkbox.checked);

  // 필수값(성명, 연락처, 이메일, 하단 동의 체크 2개)
  const submitBtn = document.getElementById("submitBookingButton");
  let isSubmitOk = (
      name && tell && email 
      // && company
      // && rentalDate && rentalPlace && rentalType && startTime && closeTime && message
      && agree01 && agree02
  );

  // 2025.06.26 disabled 처리 제거
  if(isSubmitOk) {
    if (!submitBtn.classList.contains('active')) {
      submitBtn.classList.add('active');
    }
    // submitBtn.disabled = false; // !isSubmitOk;
  } else {
    submitBtn.classList.remove("active"); // 조건 안 맞으면 제거
    // submitBtn.disabled = true;
  }
}

function bindingEvent_requiredCheckInpus() {
  // 필수값(성명, 연락처, 이메일, 하단 동의 체크 2개)

  document.getElementById("name").addEventListener("input", validateInputs);
  document.getElementById("tell").addEventListener("input", validateInputs);
  document.getElementById("email").addEventListener("input", validateInputs);
  // document.getElementById("company").addEventListener("input", validateInputs);

  // document.getElementById("dateSelect").addEventListener("input", validateInputs);
  // document.querySelectorAll('input[name="rentalPlace"]').forEach((cb) => {
  //   cb.addEventListener("change", validateInputs);
  // });
  // document.querySelectorAll('input[name="rentalType"]').forEach((cb) => {
  //   cb.addEventListener("change", validateInputs);
  // });
  // document.getElementById("startTime").addEventListener("input", validateInputs);
  // document.getElementById("closeTime").addEventListener("input", validateInputs);
  // document.getElementById("message").addEventListener("input", validateInputs);

  document.querySelector("#agree01").addEventListener("change", validateInputs);
  document.querySelector("#agree02").addEventListener("change", validateInputs);
}

function getCheckboxValues(name) {
  const checkedBoxes = document.querySelectorAll(
    'input[name="' + name + '"]:checked'
  );
  return Array.from(checkedBoxes).map((cb) => cb.value);
}

/**
 * 달력 폼 css 처리
 */
function bindingEvent_dateSelectCss() {
  const dateInput = document.getElementById("dateSelect");

  dateInput.addEventListener("input", function () {
    if (dateInput.value.trim() !== "") {
      dateInput.classList.add("txt-date");
    } else {
      dateInput.classList.remove("txt-date");
    }
  });
}