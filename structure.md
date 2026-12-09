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
    D --> E{"비밀 코드<br>넣었나?"}
    E -->|No| F["비밀 코드 입력<br>직접"]
    F --> E
    E -->|Yes| G["관리자 계정 만들기<br>직접"]
    G --> H["카카오 지도에<br>새 주소 등록"]
    H --> I["진짜 주소로 연결<br>jijokrealty.com"]
    I --> J(["문자 알림 방법 정하기"])

    classDef base fill:#ececff,stroke:#9b8fd4,color:#333,stroke-width:1.5px
    classDef done fill:#e3f4e8,stroke:#7bb88f,color:#2d4a37,stroke-width:1.5px
    classDef todo fill:#fdeedd,stroke:#e0a35e,color:#5a3b17,stroke-width:1.5px
    class A,B,C,D done
    class E,F,G,H,I,J todo
```

## 4. 사이트 안의 구성 (어디에 무엇이 있나)

```mermaid
flowchart TB
    U["손님 / 아버지"] --> CF["Cloudflare<br>도메인과 사이트 집"]
    CF --> S["화면<br>소개 · 매물 · 상담 폼"]
    CF --> W["서버 Worker<br>매물 주기 · 신청 받기 · 로그인 확인"]
    W --> DB[("창고 D1<br>매물 · 사진 · 상담 · 계정")]
    W -.-> K["카카오 지도"]
    W -.-> M["문자 알림<br>방법 미정"]

    classDef base fill:#ececff,stroke:#9b8fd4,color:#333,stroke-width:1.5px
    classDef done fill:#e3f4e8,stroke:#7bb88f,color:#2d4a37,stroke-width:1.5px
    classDef todo fill:#fdeedd,stroke:#e0a35e,color:#5a3b17,stroke-width:1.5px
    class U base
    class CF,S,W,DB done
    class K,M todo
```
