# 지족공인중개사 웹사이트 흐름도

화살표를 따라가며 읽으면 돼요. 마름모는 "맞으면 / 아니면"으로 갈라지는 곳이에요.

색깔: 🟩 초록 = 완료 · 🟧 주황 = 남은 일 · 🟪 보라 = 보통 단계

## 1. 손님이 사이트를 쓰면 생기는 일

```mermaid
flowchart LR
    A["손님이 사이트 접속<br>jijokrealty.com"] --> B["매물 목록 보기"]
    B --> C{"상담 신청할까?"}
    C -->|Yes| D["신청서 작성"]
    C -->|No| G(["둘러보고 종료"])
    D --> E["서버가 창고에 저장"]
    E --> F["관리자 화면에 표시"]
    F --> H(["아버지가 확인하고 연락"])

    classDef base fill:#ececff,stroke:#9b8fd4,color:#333,stroke-width:1.5px
    classDef done fill:#e3f4e8,stroke:#7bb88f,color:#2d4a37,stroke-width:1.5px
    classDef todo fill:#fdeedd,stroke:#e0a35e,color:#5a3b17,stroke-width:1.5px
    class A,B,C,D,G base
    class E,F,H done
```

## 2. 아버지가 매물을 올리는 일

```mermaid
flowchart LR
    A["관리자 주소 접속<br>/admin/"] --> B{"로그인 성공?"}
    B -->|No| A
    B -->|Yes| C["매물 올리기"]
    C --> D["사진 선택"]
    D --> E["사진 자동 축소"]
    E --> F["창고에 저장"]
    F --> G{"공개할까?"}
    G -->|Yes| H(["손님 화면에 매물 표시"])
    G -->|No| I(["비공개로 보관"])

    classDef base fill:#ececff,stroke:#9b8fd4,color:#333,stroke-width:1.5px
    classDef done fill:#e3f4e8,stroke:#7bb88f,color:#2d4a37,stroke-width:1.5px
    class A,B,C,D,E,F,G,H,I done
```

## 3. 우리가 앞으로 할 일 (순서대로)

```mermaid
flowchart LR
    A["도구 설치<br>wrangler"] --> B["Cloudflare 로그인 승인"]
    B --> C["창고 만들기"]
    C --> D["임시 주소에 올리기"]
    D --> E["비밀 코드 넣기"]
    E --> F["관리자 계정 만들기"]
    F --> G["카카오 지도 연결<br>도메인 등록 + JS 키"]
    G --> H["사진 올리기 시험"]
    H --> I["상담 신청 시험"]
    I --> J["문자 알림 연결<br>솔라피 키 + 충전"]
    J --> K["시험 매물 정리<br>진짜 매물 등록"]
    K --> L["회사 소개 글 점검"]
    L --> M["진짜 주소로 연결<br>jijokrealty.com"]
    M --> N(["정리<br>main 합치기 · 옛 PHP 삭제"])

    classDef base fill:#ececff,stroke:#9b8fd4,color:#333,stroke-width:1.5px
    classDef done fill:#e3f4e8,stroke:#7bb88f,color:#2d4a37,stroke-width:1.5px
    classDef todo fill:#fdeedd,stroke:#e0a35e,color:#5a3b17,stroke-width:1.5px
    class A,B,C,D,E,F,G done
    class H,I,J,K,L,M,N todo
```

기준일 2026-12-09. 초록은 끝난 것이고, 주황은 남은 것이에요. 문자 알림은 솔라피 새 키를 만들고 잔액을 충전해야 해서 저녁에 하기로 했어요.

## 4. 사이트 안의 구성 (어디에 무엇이 있나)

```mermaid
flowchart TB
    U["손님 / 아버지"] --> CF["Cloudflare<br>도메인과 사이트 집"]
    CF --> S["화면<br>소개 · 매물 · 상담 폼"]
    CF --> W["서버 Worker<br>매물 주기 · 신청 받기 · 로그인 확인"]
    W --> DB[("창고 D1<br>매물 · 사진 · 상담 · 계정")]
    W -.-> K["카카오 지도"]
    W -.-> M["문자 알림<br>솔라피 연결 예정"]

    classDef base fill:#ececff,stroke:#9b8fd4,color:#333,stroke-width:1.5px
    classDef done fill:#e3f4e8,stroke:#7bb88f,color:#2d4a37,stroke-width:1.5px
    classDef todo fill:#fdeedd,stroke:#e0a35e,color:#5a3b17,stroke-width:1.5px
    class U base
    class CF,S,W,DB,K done
    class M todo
```
